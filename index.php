<!DOCTYPE html>
<html>
<head>
  <title>choo-php-ssr</title>
</head>
<?php

  require __DIR__ . '/vendor/autoload.php';

  use Chenos\V8JsModuleLoader\ModuleLoader;

  $loader = new ModuleLoader(__DIR__);
  $loader->setExtensions('.js');
  $loader->setEntryDir(__DIR__);
  $loader->addVendorDir(__DIR__.'/node_modules');

  $v8 = new V8Js();

  $v8->setModuleNormaliser([$loader, 'normaliseIdentifier']);
  $v8->setModuleLoader([$loader, 'loadModule']);

  try {
    $choo = [
      'var module = {parent:true}',
      file_get_contents('index.js')
    ];
    $v8->executeString(implode(PHP_EOL, $choo), 'choo-on-server');
  } catch (V8JsException $e) {
    var_dump($e);
  }

?>
<script src="bundle.js"></script>
</html>