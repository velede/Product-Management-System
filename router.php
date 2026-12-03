    <?php

    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);



    $routes = [

        "/"                     => "controller/products.php",
        "/product"              => "controller/product.php",
        "/product/edit"         => "controller/product-edit.php",
        "/products/create"      => "controller/product-create.php",
        "/product/delete"       => "controller/product-delete.php"
    ];

    function route($uri, $routes) {
        if (array_key_exists($uri, $routes)) {
            require $routes[$uri];
        } else {
            http_response_code(404);
            echo "404 Not Found";
        }
    }
