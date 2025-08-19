<?php
/**
 * Plugin Name: TMDB Movies Display
 * Description: Display popular movies from The Movie Database (TMDB) API using shortcode.
 * Version: 1.0
 * Author: Oeub Rochom
 */

function tmdb_movies_shortcode() {
    $api_url = "https://api.themoviedb.org/3/movie/popular?api_key=bd0cd23e09ed4f15c02ee91fb4e99bc2&language=en-US";

    // Fetch API data
    $response = wp_remote_get($api_url);

    if (is_wp_error($response)) {
        return "Failed to fetch movies.";
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (empty($data['results'])) {
        return "No movies found.";
    }

    // Build output
    $output = "<div class='tmdb-movies'>";
    foreach ($data['results'] as $movie) {
        $title = esc_html($movie['title']);
        $poster = "https://image.tmdb.org/t/p/w200" . $movie['poster_path'];
        $output .= "
            <div class='movie-item' style='margin:10px; display:inline-block; text-align:center;'>
                <img src='{$poster}' alt='{$title}' style='width:150px; border-radius:8px;'><br>
                <strong>{$title}</strong>
            </div>
        ";
    }
    $output .= "</div>";

    return $output;
}
add_shortcode('tmdb_movies', 'tmdb_movies_shortcode');
