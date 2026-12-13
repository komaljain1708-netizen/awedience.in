<?php
ob_start();
include_once('./includes/connect.php');
include_once('./api/detail.php');

session_start();

/*
|--------------------------------------------------------------------------
| Render the loader before the history API calls
|--------------------------------------------------------------------------
|
| The history data below can require several TMDB requests. Rendering this
| first gives the browser something to display while PHP prepares the page.
*/
include_once('./includes/header.php');
?>

<script>
    document.getElementById('pageLoader').style.display = 'flex';
</script>

<?php
ob_end_flush();
flush();

$history = [
    'movie'  => [],
    'series' => []
];

$historyYears = [];

/*
|--------------------------------------------------------------------------
| Check logged-in user
|--------------------------------------------------------------------------
*/
if (isset($_SESSION['id']) && !empty($_SESSION['id'])) {

    $userId = (int) $_SESSION['id'];

    /*
    |--------------------------------------------------------------------------
    | Get latest active watchlist record for each movie/series
    |--------------------------------------------------------------------------
    |
    | Same user + same type + same tmdb_id
    | will appear only once.
    |
    | action = watchlist
    | status = active
    |
    */
    $sql = "
        SELECT 
            uf.tmdb_id,
            uf.type,
            uf.create_date
        FROM user_favorites uf

        INNER JOIN (
            SELECT 
                user_id,
                type,
                tmdb_id,
                MAX(id) AS latest_id
            FROM user_favorites
            WHERE user_id = ?
              AND type IN ('movie', 'series')
              AND action = 'watched'
              AND status = 'active'
            GROUP BY user_id, type, tmdb_id
        ) latest
            ON uf.id = latest.latest_id

        ORDER BY uf.create_date DESC, uf.id DESC
    ";

    $statement = mysqli_prepare($dbc, $sql);

    if ($statement) {

        mysqli_stmt_bind_param($statement, 'i', $userId);

        mysqli_stmt_execute($statement);

        $result = mysqli_stmt_get_result($statement);

        if ($result) {

            while ($item = mysqli_fetch_assoc($result)) {

                /*
                |--------------------------------------------------------------------------
                | Validate date
                |--------------------------------------------------------------------------
                */
                if (empty($item['create_date'])) {
                    continue;
                }

                $savedAt = strtotime($item['create_date']);

                if ($savedAt === false) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Year / Month
                |--------------------------------------------------------------------------
                */
                $year = date('Y', $savedAt);
                $month = date('F', $savedAt);
                $monthNumber = date('m', $savedAt);

                $type = $item['type'];
                $tmdbId = (int) $item['tmdb_id'];

                /*
                |--------------------------------------------------------------------------
                | Only movie / series
                |--------------------------------------------------------------------------
                */
                if (!in_array($type, ['movie', 'series'], true)) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Get TMDB details
                |--------------------------------------------------------------------------
                */
                $details = detail($type, $tmdbId);

                /*
                |--------------------------------------------------------------------------
                | Movie title / Series name
                |--------------------------------------------------------------------------
                */
                $title = 'Untitled';

                if (!empty($details['title'])) {
                    $title = $details['title'];
                } elseif (!empty($details['name'])) {
                    $title = $details['name'];
                }

                /*
                |--------------------------------------------------------------------------
                | Poster
                |--------------------------------------------------------------------------
                */
                $poster = '';

                if (!empty($details['poster_path'])) {
                    $poster = $details['poster_path'];
                }

                /*
                |--------------------------------------------------------------------------
                | Store history
                |--------------------------------------------------------------------------
                */
                if (!isset($history[$type][$year])) {
                    $history[$type][$year] = [];
                }

                if (!isset($history[$type][$year][$monthNumber])) {
                    $history[$type][$year][$monthNumber] = [
                        'name'  => $month,
                        'items' => []
                    ];
                }

                $history[$type][$year][$monthNumber]['items'][] = [
                    'id'    => $tmdbId,
                    'title' => $title,
                    'poster'=> $poster,
                    'date'  => $item['create_date']
                ];

                /*
                |--------------------------------------------------------------------------
                | Store available years
                |--------------------------------------------------------------------------
                */
                $historyYears[$year] = true;
            }
        }

        mysqli_stmt_close($statement);
    }
}

/*
|--------------------------------------------------------------------------
| Sort years newest first
|--------------------------------------------------------------------------
*/
$historyYears = array_keys($historyYears);

rsort($historyYears, SORT_NUMERIC);

?>

<style>
    #WatchHistory select {
        background: #111111;
        border-radius: 8px !important;
        border: 1px solid #231f20 !important;
        padding: 10px 15px;
        margin-bottom: 20px;
        width: 100%;
        font-size: 14px;
        color: #fff;
    }

    #WatchHistory .history-filter-label {
        display: inline-flex;
        align-items: center;
        height: 40px;
        margin-bottom: 20px !important;
    }
</style>

<div class="container-xxl position-relative w-93vh mt-5 pt-5" id="WatchHistory">

        <div class="row">

            <!-- Page title -->
            <div class="col-12 text-white d-flex pb-3">

                <a
                    href="profilePage.php"
                    class="p-2">

                    <img 
                        src="src/images/back.png"
                        alt="Back"
                    />

                </a>

                <h4 class="m-0 mt-2">

                    &nbsp;&nbsp;Watch History

                </h4>

            </div>


            <!-- Filters -->
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3" aria-label="Filter watch history">

                    <!-- Year -->
                    <label 
                        class="history-filter-label"
                        for="history-year">

                        Year

                    </label>

                    <select 
                        class="form-select w-auto"
                        id="history-year">

                        <option value="" selected>

                            Select year

                        </option>

                        <?php foreach ($historyYears as $year) { ?>

                            <option value="<?php echo htmlspecialchars($year, ENT_QUOTES, 'UTF-8'); ?>">

                                <?php echo htmlspecialchars($year, ENT_QUOTES, 'UTF-8'); ?>

                            </option>

                        <?php } ?>

                    </select>


                    <!-- Month -->
                    <span 
                        id="history-month-control"
                        hidden>

                        <label 
                            class="history-filter-label"
                            for="history-month">

                            Month

                        </label>

                        <select 
                            class="form-select w-auto d-inline-block"
                            id="history-month">

                            <option value="all">All months</option>

                        </select>

                    </span>

                </div>

            <!-- Tabs -->
            <ul 
                class="nav nav-pills mb-3 col-5"
                id="pills-tab"
                role="tablist">

                <!-- Movies -->
                <li 
                    class="nav-item"
                    role="presentation">

                    <button 
                        class="nav-link active"
                        id="pills-home-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#pills-home"
                        type="button"
                        role="tab"
                        aria-controls="pills-home"
                        aria-selected="true">

                        Movies

                    </button>

                </li>


                <!-- Series -->
                <li 
                    class="nav-item"
                    role="presentation">

                    <button 
                        class="nav-link"
                        id="pills-profile-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#pills-profile"
                        type="button"
                        role="tab"
                        aria-controls="pills-profile"
                        aria-selected="false">

                        Series

                    </button>

                </li>

            </ul>


            <!-- Tab content -->
            <div 
                class="tab-content"
                id="pills-tabContent">


                <?php

                $tabs = [

                    'movie' => [
                        'id'     => 'pills-home',
                        'label'  => 'Movies',
                        'active' => true
                    ],

                    'series' => [
                        'id'     => 'pills-profile',
                        'label'  => 'Series',
                        'active' => false
                    ]

                ];

                ?>


                <?php foreach ($tabs as $type => $tab) { ?>

                    <div 
                        class="tab-pane fade<?php echo $tab['active'] ? ' show active' : ''; ?>"
                        id="<?php echo $tab['id']; ?>"
                        role="tabpanel"
                        aria-labelledby="<?php echo $tab['id']; ?>-tab">


                        <?php if (empty($history[$type])) { ?>

                            <p class="empty-history">

                                No <?php echo strtolower($tab['label']); ?> 
                                in your watch history yet.

                            </p>

                        <?php } else { ?>


                            <?php

                            /*
                            |--------------------------------------------------------------------------
                            | Sort years newest first
                            |--------------------------------------------------------------------------
                            */

                            $typeYears = $history[$type];

                            krsort($typeYears, SORT_NUMERIC);

                            ?>


                            <?php foreach ($typeYears as $year => $months) { ?>

                                <?php

                                /*
                                |--------------------------------------------------------------------------
                                | Sort months newest first
                                |--------------------------------------------------------------------------
                                */

                                krsort($months, SORT_NUMERIC);

                                ?>


                                <?php foreach ($months as $monthNumber => $month) { ?>


                                    <div 
                                        class="history-group"
                                        data-year="<?php echo htmlspecialchars($year, ENT_QUOTES, 'UTF-8'); ?>"
                                        data-month="<?php echo htmlspecialchars($month['name'], ENT_QUOTES, 'UTF-8'); ?>">


                                        <!-- Month heading -->
                                        <h4 class="m-0 mt-2 text-white">

                                            <?php echo htmlspecialchars(
                                                $month['name'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>

                                        </h4>


                                        <!-- Movies / Series -->
                                        <div class="row">


                                            <?php foreach ($month['items'] as $item) { ?>

                                                <div 
                                                    class="col-4 position-relative p-2 history-item"
                                                    id="<?php echo $type . '-' . (int)$item['id']; ?>"
                                                    onclick="goToDetails(
                                                        <?php echo (int)$item['id']; ?>,
                                                        '<?php echo htmlspecialchars($type, ENT_QUOTES, 'UTF-8'); ?>'
                                                    )">


                                                    <?php if (!empty($item['poster'])) { ?>

                                                        <img 
                                                            src="https://image.tmdb.org/t/p/w500/<?php echo htmlspecialchars(
                                                                $item['poster'],
                                                                ENT_QUOTES,
                                                                'UTF-8'
                                                            ); ?>"
                                                            class="movie-series-img rounded w-100 shadow"
                                                            alt="<?php echo htmlspecialchars(
                                                                $item['title'],
                                                                ENT_QUOTES,
                                                                'UTF-8'
                                                            ); ?>"
                                                            title="<?php echo htmlspecialchars(
                                                                $item['title'],
                                                                ENT_QUOTES,
                                                                'UTF-8'
                                                            ); ?>"
                                                        />

                                                    <?php } else { ?>

                                                        <div 
                                                            class="text-white p-3 bg-dark rounded">

                                                            <?php echo htmlspecialchars(
                                                                $item['title'],
                                                                ENT_QUOTES,
                                                                'UTF-8'
                                                            ); ?>

                                                        </div>

                                                    <?php } ?>


                                                </div>

                                            <?php } ?>


                                        </div>

                                    </div>


                                <?php } ?>

                            <?php } ?>


                        <?php } ?>


                    </div>

                <?php } ?>


            </div>

        </div>

    </div>

</main>


<!-- JS -->
<script src="src/js/jquery.min.js"></script>
<script src="src/js/bootstrap.min.js"></script>


<script>

    /*
    |--------------------------------------------------------------------------
    | Go to Movie / Series Details
    |--------------------------------------------------------------------------
    */

    function goToDetails(id, type) {

        if (!id || !type) {
            return;
        }

        if (type === 'movie') {

            window.location.href =
                'movieDetailPage.php?movie_id=' + encodeURIComponent(id);

        } else if (type === 'series') {

            window.location.href =
                'seriesDetailPage.php?series_id=' + encodeURIComponent(id);

        }

    }

    /*
    |--------------------------------------------------------------------------
    | History Filters
    |--------------------------------------------------------------------------
    */

    (function () {

        const yearSelect =
            document.getElementById('history-year');

        const monthSelect =
            document.getElementById('history-month');

        const monthControl =
            document.getElementById('history-month-control');

        const groups =
            Array.from(
                document.querySelectorAll(
                    '#WatchHistory .history-group'
                )
            );


        const months = [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ];


        /*
        |--------------------------------------------------------------------------
        | Update months according to selected year
        |--------------------------------------------------------------------------
        */

function updateMonths() {

    const selectedYear = yearSelect.value;

    // No year selected
    if (!selectedYear) {

        monthControl.hidden = true;

        monthSelect.innerHTML =
            '<option value="all">All months</option>';

        // Show ALL history by default
        groups.forEach(function (group) {
            group.hidden = false;
        });

        return;
    }

    // Show month selector
    monthControl.hidden = false;

    // Find available months
    const availableMonths = months.filter(function (month) {

        return groups.some(function (group) {

            return (
                group.dataset.year === selectedYear &&
                group.dataset.month === month
            );

        });

    });

    // Reset month dropdown
    monthSelect.innerHTML =
        '<option value="all">All months</option>';

    // Add available months
    availableMonths.forEach(function (month) {

        const option = document.createElement('option');

        option.value = month;
        option.textContent = month;

        monthSelect.appendChild(option);

    });

    filterHistory();
}

        /*
        |--------------------------------------------------------------------------
        | Filter history
        |--------------------------------------------------------------------------
        */

        function filterHistory() {

            const selectedYear =
                yearSelect.value;

            const selectedMonth =
                monthSelect.value;


            groups.forEach(function (group) {

                      const matches =
                !selectedYear ||
                (
                    group.dataset.year === selectedYear &&
                    (selectedMonth === 'all' || group.dataset.month === selectedMonth)
                );

                group.hidden = !matches;

            });

        }


        /*
        |--------------------------------------------------------------------------
        | Year change
        |--------------------------------------------------------------------------
        */

        yearSelect.addEventListener(
            'change',
            updateMonths
        );


        /*
        |--------------------------------------------------------------------------
        | Month change
        |--------------------------------------------------------------------------
        */

        monthSelect.addEventListener(
            'change',
            filterHistory
        );


        /*
        |--------------------------------------------------------------------------
        | Initial state
        |--------------------------------------------------------------------------
        */

        updateMonths();

    }());

</script>


<?php

include_once('./includes/footer.php');

?>
