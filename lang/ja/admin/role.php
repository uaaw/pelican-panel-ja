<?php

return [
    'nav_title' => 'ロール',
    'model_label' => 'ロール',
    'model_label_plural' => 'ロール',
    'no_roles' => 'ロールがありません',
    'name' => 'ロール名',
    'permissions' => '権限',
    'in_use' => '使用中',
    'all' => 'すべて',
    'root_admin' => ':role にはすべての権限があります。',
    'root_admin_delete' => 'Root Admin は削除できません',
    'users' => 'ユーザー',
    'nodes' => 'ノード',
    'nodes_hint' => '空白のままにするとすべてのノードへのアクセスを許可します。',

    // Permission section headings (RolePermissionModels enum + special permission groups)
    'models' => [
        'apiKey' => 'API キー',
        'allocation' => 'アロケーション',
        'databaseHost' => 'データベースホスト',
        'database' => 'データベース',
        'egg' => 'Egg',
        'mount' => 'マウント',
        'node' => 'ノード',
        'role' => 'ロール',
        'server' => 'サーバー',
        'user' => 'ユーザー',
        'webhook' => 'ウェブフック',
        'settings' => '設定',
        'health' => 'ヘルス',
        'activityLog' => 'アクティビティログ',
        'panelLog' => 'パネルログ',
        'plugin' => 'プラグイン',
    ],

    // Permission checkbox labels (RolePermissionPrefixes enum + model-specific/special prefixes)
    'permissions_list' => [
        'viewList' => '一覧を表示',
        'view' => '表示',
        'create' => '作成',
        'update' => '更新',
        'delete' => '削除',
        'import' => 'インポート',
        'export' => 'エクスポート',
        'seeIps' => 'IP を表示',
    ],
];