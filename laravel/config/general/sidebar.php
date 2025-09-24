<?php
    return [
        'list_module' => [
            'users' => [
                'title' => 'User',
                'icon' => 'bi bi-person-fill',
                'submodule' => [
                    'index' => [
                        'title' => 'User List',
                        'icon' => 'i bi-people-fill',
                        'router' => 'admin.users.index'
                    ],
                    'create' => [
                        'title' => 'Create User',
                        'icon' => 'bi bi-person-add',
                        'router' => 'admin.users.create',
                    ],
                ]
            ],
            'videos' => [
                'title' => 'Video',
                'icon' => 'bi bi-film',
                'submodule' => [
                    'index' => [
                        'title' => 'Video List',
                        'icon' => 'bi bi-collection-play',
                        'router' => 'admin.videos.index'
                    ],
                    'create' => [
                        'title' => 'Create Video',
                        'icon' => 'bi bi-play-circle',
                        'router' => 'admin.videos.create',
                    ],
                ]
            ],
            'categories' => [
                'title' => 'Category',
                'icon' => 'bi bi-folder',
                'submodule' => [
                    'index' => [
                        'title' => 'Category List',
                        'icon' => 'bi bi-list-ul',
                        'router' => 'admin.categories.index'
                    ],
                    'create' => [
                        'title' => 'Create Category',
                        'icon' => 'bi bi-plus-square',
                        'router' => 'admin.categories.create',
                    ],
                ]
            ],

            'domains' => [
                'title' => 'Domain',
                'icon' => 'bi bi-globe',
                'submodule' => [
                    'index' => [
                        'title' => 'Domain List',
                        'icon' => 'bi bi-list',
                        'router' => 'admin.domains.index'
                    ],
                    'create' => [
                        'title' => 'Create Domain',
                        'icon' => 'bi bi-plus-circle',
                        'router' => 'admin.domains.create',
                    ],
                ]
            ],

            'tags' => [
                'title' => 'Tag',
                'icon' => 'bi bi-tags',
                'submodule' => [
                    'index' => [
                        'title' => 'Tag List',
                        'icon' => 'bi bi-list',
                        'router' => 'admin.tags.index'
                    ],
                    'create' => [
                        'title' => 'Create Tag',
                        'icon' => 'bi bi-plus-circle',
                        'router' => 'admin.tags.create',
                    ],
                ]
            ], 
        ],
    ];
