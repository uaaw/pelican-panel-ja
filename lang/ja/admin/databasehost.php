<?php

return [
    'nav_title' => 'データベースホスト',
    'model_label' => 'データベースホスト',
    'model_label_plural' => 'データベースホスト',
    'table' => [
        'database' => 'データベース',
        'name' => '名前',
        'host' => 'ホスト',
        'port' => 'ポート',
        'name_helper' => '空白のままにするとランダムな名前が自動生成されます',
        'username' => 'ユーザー名',
        'password' => 'パスワード',
        'remote' => '接続元',
        'remote_helper' => '接続を許可する元です。空白の場合はどこからでも接続を許可します。',
        'max_connections' => '最大接続数',
        'created_at' => '作成日時',
        'connection_string' => 'JDBC 接続文字列',
    ],
    'error' => 'ホストへの接続エラー',
    'host' => 'ホスト',
    'host_help' => 'このパネルからこの MySQL ホストに接続して新しいデータベースを作成する際に使用する IP アドレスまたはドメイン名です。',
    'port' => 'ポート',
    'port_help' => 'このホストで MySQL が動作しているポートです。',
    'max_database' => '最大データベース数',
    'max_databases_help' => 'このホストで作成できるデータベースの最大数です。上限に達すると、このホストでは新しいデータベースを作成できません。空白は無制限です。',
    'display_name' => '表示名',
    'display_name_help' => 'エンドユーザーに表示する IP アドレスまたはドメイン名です。',
    'username' => 'ユーザー名',
    'username_help' => 'システム上で新しいユーザーとデータベースを作成するのに十分な権限を持つアカウントのユーザー名です。',
    'password' => 'パスワード',
    'password_help' => 'データベースユーザーのパスワードです。',
    'linked_nodes' => 'リンクされたノード',
    'linked_nodes_help' => '選択したノード上のサーバーにデータベースを追加する際、このデータベースホストがデフォルトとして使用されます。',
    'connection_error' => 'データベースホストへの接続エラー',
    'no_database_hosts' => 'データベースホストがありません',
    'no_databases' => 'データベースがありません',
    'no_nodes' => 'ノードがありません',
    'nodes' => 'ノード',
    'delete_help' => 'データベースホストにデータベースがあります',
    'unlimited' => '無制限',
    'anywhere' => 'どこからでも',

    'rotate' => 'ローテーション',
    'rotate_password' => 'パスワードをローテーション',
    'rotated' => 'パスワードをローテーションしました',
    'rotate_error' => 'パスワードのローテーションに失敗しました',
    'databases' => 'データベース',

    'setup' => [
        'preparations' => '準備',
        'database_setup' => 'データベースのセットアップ',
        'panel_setup' => 'パネルのセットアップ',

        'note' => '現在、データベースホストでは MySQL/ MariaDB データベースのみがサポートされています！',
        'different_server' => 'パネルとデータベースは同じサーバーに<i>ない</i>ですか？',

        'database_user' => 'データベースユーザー',
        'cli_login' => '<code>mysql -u root -p</code> を使用して mysql cli にアクセスします。',
        'command_create_user' => 'ユーザーを作成するコマンド',
        'command_assign_permissions' => '権限を割り当てるコマンド',
        'cli_exit' => 'mysql cli を終了するには <code>exit</code> を実行します。',
        'external_access' => '外部アクセス',
        'allow_external_access' => '
                                    <p>サーバーが接続できるように、この MySQL インスタンスへの外部アクセスを許可する必要がある場合があります。</p>
                                    <br>
                                    <p>そのためには、OS や MySQL のインストール方法によって場所が異なる <code>my.cnf</code> を開きます。<code>find /etc -iname my.cnf</code> と入力して場所を特定できます。</p>
                                    <br>
                                    <p><code>my.cnf</code> を開き、ファイルの末尾に以下のテキストを追加して保存します:<br>
                                    <code>[mysqld]<br>bind-address=0.0.0.0</code></p>
                                    <br>
                                    <p>MySQL/ MariaDB を再起動して変更を適用します。これによりデフォルトの MySQL 設定が上書きされ、デフォルトでは localhost からのリクエストのみを受け付けます。この更新により、すべてのインターフェースでの接続、つまり外部接続が可能になります。ファイアウォールで MySQL ポート（デフォルト 3306）を許可してください。</p>
                                ',
    ],
];