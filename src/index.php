<?php

declare(strict_types=1);

namespace AndreaPeverelli\PhxShowcase;

require_once("../vendor/autoload.php");

use AndreaPeverelli\PhxCore\App;
use AndreaPeverelli\PhxBaseline\Heading;
use AndreaPeverelli\PhxBaseline\HeadingProps;
use AndreaPeverelli\PhxCore\Settings\Setting;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$logger = (new Logger("phx"))->pushHandler(new StreamHandler("php://stderr"));
$app = new App(logger: $logger, settings: Setting::loadAll());

$heading = new Heading(
    props: new HeadingProps(content: "Test H1"),
    app: $app,
);

$body = $heading->html;

echo $app->renderPage(body: $body, components: [$heading]);
