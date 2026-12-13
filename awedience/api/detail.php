<?php
$apiKey = '094bbb72ddc9ec1e4b3138b338da8c9f'; 
// define('TMDB_API_KEY', '094bbb72ddc9ec1e4b3138b338da8c9f');
// echo "111";
function detail($type, $id){
      global $apiKey;
    $url = '';
    //https://api.themoviedb.org/3/movie/${movieId}?api_key=${apiKey}&language=en-US&append_to_response=videos
    if($type == 'movie'){
        $url = 'https://api.themoviedb.org/3/movie/'.$id.'?api_key='.$apiKey.'&language=en-US&append_to_response=videos';
    }elseif($type=='series'){
         $url = 'https://api.themoviedb.org/3/tv/'.$id.'?api_key='.$apiKey.'&language=en-US';
    }elseif($type=='actor'){
         $url = 'https://api.themoviedb.org/3/person/'.$id.'?api_key='.$apiKey.'&language=en-US';
    }
     $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}


function movieimage($id){
    //https://api.themoviedb.org/3/movie/${movieId}/images?api_key=${apiKey}
    global $apiKey;
    $url = '';
    $url = 'https://api.themoviedb.org/3/movie/'.$id.'/images?api_key='.$apiKey;
     $ch = curl_init();


    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    //return json_decode($response, true);
    
$data = json_decode($response, true);
// $backdrops = array_slice($data['backdrops'] ?? [], 0, 3);
return $data['backdrops'];
}

function moviecast($id){
    //https://api.themoviedb.org/3/movie/${movieId}/credits?api_key=${apiKey}&language=en-US
    
    global $apiKey;
    $url = '';
    $url = 'https://api.themoviedb.org/3/movie/'.$id.'/credits?api_key='.$apiKey.'&language=en-US';
     $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}


function extractMovieIds($content) {

    preg_match_all(
        '/(movie_id|series_id)=(\d+)/',
        $content,
        $matches
    );

    $result = [];

    if (!empty($matches[2])) {

        foreach ($matches[2] as $key => $id) {

            $result[] = [
                'type' => $matches[1][$key], // movie_id OR series_id
                'id'   => $id
            ];
        }
    }

    return $result;
}


function getPoster($id, $type = 'movie') {

    $apiKey = "094bbb72ddc9ec1e4b3138b338da8c9f";

    $endpoint = ($type == 'series_id') ? 'tv' : 'movie';

    $url = "https://api.themoviedb.org/3/".$endpoint."/".$id."?api_key=".$apiKey;

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);

    curl_close($ch);

    $data = json_decode($response, true);

    // BACKDROP IMAGE (Horizontal)
    if(!empty($data['backdrop_path'])){

        return "https://image.tmdb.org/t/p/w1280".$data['backdrop_path'];
    }

    // fallback poster
    if(!empty($data['poster_path'])){

        return "https://image.tmdb.org/t/p/w780".$data['poster_path'];
    }

    return '';
}


function replaceMovieLinksWithGallery($content) {

    $items = extractMovieIds($content);

    if (!empty($items)) {

        foreach ($items as $item) {

            $id   = $item['id'];
            $type = $item['type'];

            $poster = getPoster($id, $type);

            if(empty($poster)){
                continue;
            }

$galleryHtml = '
<div style="
    width:100%;
    text-align:center;
    margin:20px 0;
">
    <img src="'.$poster.'" 
         download="false"
         draggable="false"
         oncontextmenu="return false;"
         style="
            width:100%; 
              height:250px;
            border-radius:18px;
            display:block;
            margin:auto;
            pointer-events:none;
            user-select:none;
            -webkit-user-drag:none;
         ">
</div>';
            // movie link
            if($type == 'movie_id') {

                $content = preg_replace(
                    '/<a[^>]*href="[^"]*movieDetailPage\.php\?movie_id='.$id.'[^"]*"[^>]*>(.*?)<\/a>/i',
                    $galleryHtml,
                    $content,
                    1
                );

            } else {

                // series link
                $content = preg_replace(
                    '/<a[^>]*href="[^"]*seriesDetailPage\.php\?series_id='.$id.'[^"]*"[^>]*>(.*?)<\/a>/i',
                    $galleryHtml,
                    $content,
                    1
                );
            }
        }
    }

    return $content;
}