<?php
namespace Deployer;

require 'recipe/laravel.php';

// Config

set('application', 'todo_amolla');
set('repository', 'https://github.com/angelbatoi/todo-laravel.git');
set('git_tty', true); //Terminal interactiva para git
set('keep_releases', 5);

// Ficheros y directorios compartidos y de escritura.
add('shared_files', []);
add('shared_dirs', []);
add('writable_dirs', []);

// Hosts

host('amolla.cipfpbatoi.lan')
    ->set('remote_user', 'amolla-deployer')
    ->set('identity_file', '~/.ssh/deployer_amolla')
    ->set('deploy_path', '/var/www/lan-cipfpbatoi-amolla/html');

// Hooks

#task('artisan:migrate', function() {
#    writeln('Skipping artisan:migrate');
#});

after('deploy:failed', 'deploy:unlock');

task('reload:php-fpm', function() {
    run('sudo /etc/init.d/php8.5-fpm restart');
});

after('deploy', 'reload:php-fpm');