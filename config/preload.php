<?php

if (file_exists(dirname(__DIR__).'/var/cache/prod/App_KernelProdContainer.preload.php')) {
    // NOSONAR
    require_once dirname(__DIR__).'/var/cache/prod/App_KernelProdContainer.preload.php';
}
