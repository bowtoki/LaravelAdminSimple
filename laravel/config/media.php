<?php

return [
    'image' => [
        'storage_disk' => env('IMAGE_STORAGE_DISK', 'public'),
        'base_folder' => 'uploads/images/',
        'tmp_folder' => 'uploads/tmp/images/',
        'max_size' => 10000, // KB
        'types' => 'jpg,png,jpeg',
        'sizes' => [
            'avatar' => [
                [40, 40], // [width, height]
            ],
            'banner' => [
                [200, 125],
            ],
        ],
    ],

    'file' => [
        'storage_disk' => env('FILE_STORAGE_DISK', 'public'),
        'base_folder' => 'uploads/',
        'max_size' => 1000000, // KB
        'types' => 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar',
        'types_of_input' => '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.wav,.m4a,.mp4',
        'media_types' => 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,mp4,mov,webm,ogg,oga,ogx,qt,x-flv,x-mpegURL,MP2T,3gpp,quicktime,x-msvideo,x-ms-wmv,mpga,mp3,wav,mp4a,bin,m4a,application/octet-stream',
    ],

    'videos' => [
        'storage_disk' => env('IMAGE_STORAGE_DISK', 'public'),
        'base_folder' => 'uploads/videos',
        'tmp_folder' => 'uploads/tmp/videos',
        'max_size' => 20480, // 20MB
        'types' => 'mp4',
        'sizes' => [
            
        ],
    ],
];
