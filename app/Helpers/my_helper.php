<?php

if (!function_exists('get_my_app_config')) {
    function get_my_app_config($key)
    {
        $config =  [
            'logo'             => 'img/langkat.jpeg',
            'favicon'          => 'img/langkat.jpeg',
            'hero_bg'          => asset('img/dprd.jpg'),
            'nama_dprd'        => 'DPRD Kabupaten Langkat',
            'nama_dprd2'       => 'DPRD Kabupaten Langkat',
            'email'            => 'dprdlangkat@gmail.com',
            'telpon'           => '0813-2822-6191',
            'kontak_darurat'   => '#',
            'alamat'           => '#',
            'link_facebook'    => '#',
            'link_twitter'     => '#',
            'link_instagram'   => '#',
            'link_youtube'     => '#',
        ];

        return $config[$key];
    }
}
