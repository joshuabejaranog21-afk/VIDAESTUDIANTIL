<?php
define('SITE_URL', '/vida-estudiantil/');
define('PUBLIC_URL', '/vida-estudiantil/public/');
define('SOFTUI_ASSETS', '/vida-estudiantil/creativetimofficial-soft-ui-design-system-pro-6c7fad9cdeb1215dd3405e4740e2f897754359c5/assets/');
define('PUBLIC_ASSETS', '/vida-estudiantil/public/assets/');

// Conexión a base de datos para mostrar datos en el frontend
include(__DIR__ . '/../../assets/php/template.php');
$db = new Conexion();
