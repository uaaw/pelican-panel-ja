<?php

return [
    'restart_now' => 'サーバーを今すぐ再起動します。',
    'close' => '閉じる',

    'eula' => [
        'heading' => 'Minecraft EULA',
        'description' => '下の「同意する」を押すことで、<x-filament::link href="https://minecraft.net/eula" target="_blank">Minecraft EULA </x-filament::link>に同意したものとみなされます。',
        'accept' => '同意する',
        'accepted' => 'Minecraft EULA に同意しました',
        'failed' => 'Minecraft EULA に同意できませんでした',
    ],

    'gsl_token' => [
        'heading' => '無効な GSL Token',
        'description' => 'Gameserver Login Token（GSL Token）が無効または期限切れのようです。',
        'submit' => 'GSL Token を更新',
        'info' => '<x-filament::link href="https://steamcommunity.com/dev/managegameservers" target="_blank">新しいトークンを生成</x-filament::link>して以下に入力するか、フィールドを空白のままにして完全に削除できます。',
        'updated' => 'GSL Token を更新しました',
        'failed' => 'GSL Token を更新できませんでした',
    ],

    'java_version' => [
        'heading' => 'サポートされていない Java バージョン',
        'description' => 'このサーバーは現在サポートされていない Java バージョンを実行しているため、起動できません。',
        'submit' => 'Docker イメージを更新',
        'select_version' => 'サーバーの起動を続行するには、下のリストからサポートされているバージョンを選択してください。',
        'docker_image' => 'Docker イメージ',
        'updated' => 'Docker イメージを更新しました',
        'failed' => 'Docker イメージを更新できませんでした',
    ],

    'pid_limit' => [
        'heading_admin' => 'メモリまたはプロセス制限に達しました...',
        'heading_user' => 'リソース制限に達した可能性があります...',
        'description_admin' => '<p>このサーバーは最大プロセス数またはメモリ制限に達しました。</p><p class="mt-4">Wings の設定ファイル <code>config.yml</code> で <code>container_pid_limit</code> を増やすと、この問題の解決に役立つ場合があります。</p><p class="mt-4"><b>注意：設定ファイルの変更を反映するには Wings を再起動する必要があります</b></p>',
        'description_user' => '<p>このサーバーは割り当てられた量を超えるリソースを使用しようとしています。管理者に連絡し、以下のエラーを伝えてください。</p><p class="mt-4"><code>pthread_create failed, Possibly out of memory or process/resource limits reached</code></p>',
    ],

    'steam_disk_space' => [
        'heading' => '利用可能なディスク容量が不足しています...',
        'description_admin' => '<p>このサーバーは利用可能なディスク容量を使い果たし、インストールまたは更新プロセスを完了できません。</p><p class="mt-4">このサーバーをホストしているマシンで <code class="rounded py-1 px-2">df -h</code> を実行し、十分なディスク容量があることを確認してください。ファイルを削除するか、利用可能なディスク容量を増やして問題を解決してください。</p>',
        'description_user' => '<p>このサーバーは利用可能なディスク容量を使い果たし、インストールまたは更新プロセスを完了できません。管理者に連絡し、ディスク容量の問題について伝えてください。</p>',
    ],
];