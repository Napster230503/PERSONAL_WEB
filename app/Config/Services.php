<?php

namespace Config;

use App\Libraries\GitHubRepositories;
use App\Libraries\ProjectCatalog;
use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    public static function githubRepositories(bool $getShared = true): GitHubRepositories
    {
        if ($getShared) {
            return static::getSharedInstance('githubRepositories');
        }

        return new GitHubRepositories(config(ProjectPortfolio::class), static::cache());
    }

    public static function projectCatalog(bool $getShared = true): ProjectCatalog
    {
        if ($getShared) {
            return static::getSharedInstance('projectCatalog');
        }

        return new ProjectCatalog(config(ProjectPortfolio::class));
    }
}
