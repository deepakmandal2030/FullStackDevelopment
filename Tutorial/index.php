
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php

    // Exercise 1: Indexed Array

    echo "<h2>Exercise 1: Product Categories</h2>";

    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    foreach ($categories as $category) {
        echo $category . "<br>";
    }


    // Exercise 2: Associative Array

    echo "<h2>Exercise 2: Single Product</h2>";

    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "Product Name: " . $product["name"] . "<br>";
    echo "Price: " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";


    // Exercise 3: Multi-dimensional Array

    echo "<h2>Exercise 3: Product Catalogue</h2>";

    $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"Laptop", "category"=>"Electronics", "price"=>75000, "stock"=>5],
        ["id"=>104, "name"=>"Headphones", "category"=>"Audio", "price"=>1500, "stock"=>10],
        ["id"=>105, "name"=>"Keyboard", "category"=>"Accessories", "price"=>1200, "stock"=>15]
    ];

    echo "Total Products: " . count($products) . "<br>";


    // Exercise 4: Display Product List

    echo "<h2>Exercise 4: Product List</h2>";

    foreach ($products as $item) {
        echo "Name: " . $item["name"] . "<br>";
        echo "Category: " . $item["category"] . "<br>";
        echo "Price: " . $item["price"] . "<br>";
        echo "Stock: " . $item["stock"] . "<br>";
        echo "<hr>";
    }


    // Exercise 5: Filter Products Price Greater Than 500

    echo "<h2>Exercise 5: Products Above Rs. 500</h2>";

    $expensiveProducts = array_filter($products, function($item) {
        return $item["price"] > 500;
    });

    foreach ($expensiveProducts as $item) {
        echo $item["name"] . " - Rs. " . $item["price"] . "<br>";
    }


    // Exercise 6: Filter Products Stock Below 10

    echo "<h2>Exercise 6: Products With Low Stock</h2>";

    $lowStockProducts = array_filter($products, function($item) {
        return $item["stock"] < 10;
    });

    foreach ($lowStockProducts as $item) {
        echo $item["name"] . " - Stock: " . $item["stock"] . "<br>";
    }


    // Exercise 7: Get All Product Names Using array_map()

    echo "<h2>Exercise 7: Product Names</h2>";

    $productNames = array_map(function($item) {
        return $item["name"];
    }, $products);

    foreach ($productNames as $name) {
        echo $name . "<br>";
    }


    // Exercise 8: Product Display Strings Using array_map()

    echo "<h2>Exercise 8: Product Display Strings</h2>";

    $productDetails = array_map(function($item) {
        return $item["name"] . " - Rs. " . $item["price"];
    }, $products);

    foreach ($productDetails as $detail) {
        echo $detail . "<br>";
    }


    // Exercise 9: Calculate Total Stock Value Using array_reduce()

    echo "<h2>Exercise 9: Total Stock Value</h2>";

    $totalValue = array_reduce($products, function($total, $item) {
        return $total + ($item["price"] * $item["stock"]);
    }, 0);

    echo "Total Stock Value: Rs. " . $totalValue . "<br>";


    // Exercise 10: Count Products With Stock Greater Than Zero

    echo "<h2>Exercise 10: Available Products</h2>";

    $availableProducts = array_reduce($products, function($count, $item) {
        if ($item["stock"] > 0) {
            return $count + 1;
        }
        return $count;
    }, 0);

    echo "Available Products: " . $availableProducts . "<br>";


    // Exercise 11: Reverse Product Catalogue

    echo "<h2>Exercise 11: Reversed Product Catalogue</h2>";

    $reversedProducts = array_reverse($products);

    foreach ($reversedProducts as $item) {
        echo $item["name"] . "<br>";
    }


    // Exercise 12: Create formatPrice() Function

    echo "<h2>Exercise 12: Format Price</h2>";

    function formatPrice($price) {
        return "Rs. " . $price;
    }

    foreach ($products as $item) {
        echo $item["name"] . " - " . formatPrice($item["price"]) . "<br>";
    }


    // Exercise 13: Get Products Under Price

    echo "<h2>Exercise 13: Products Under Rs. 1000</h2>";

    function getProductsUnderPrice($products, $maxPrice) {
        return array_filter($products, function($item) use ($maxPrice) {
            return $item["price"] <= $maxPrice;
        });
    }

    $underPriceProducts = getProductsUnderPrice($products, 1000);

    foreach ($underPriceProducts as $item) {
        echo $item["name"] . " - " . formatPrice($item["price"]) . "<br>";
    }

    ?>

</body>
</html>
