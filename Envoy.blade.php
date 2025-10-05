@setup
    if($env == 'staging') {
        $server = "damdam@dev.al-raqam.com -p 6210";
        $path = "/home/damdam/web/damdam.al-raqam.com";
        $healthUrl = "https://damdam.al-raqam.com/";
    }
    else {
        $server = "damdam@dev.al-raqam.com -p 6210";
        $path = "/home/damdam/web/damdam.al-raqam.com";
        $healthUrl = "https://damdam.al-raqam.com/";
    }
    $repo = "ssh://git@gitlab.alilm.uz:3022/xurshidbek/damdam.git";
@endsetup

@servers(['web' => $server])

@task('list')
    ls -l --block-size M
@endtask


@task('deploy')
    cd web/damdam.al-raqam.com/public_html/
    git stash
    git pull origin main
    /usr/bin/php8.1 /usr/local/bin/composer update
    /usr/bin/php8.1 artisan optimize
@endtask