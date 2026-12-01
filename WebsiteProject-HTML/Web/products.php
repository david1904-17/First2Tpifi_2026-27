<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="myStyles.css?<?= time(); ?>">
    <title>Products</title>
</head>

<body>
   <?php 
     include_once ("commonCode.php"); 
     navigationBar("products" ,$lang);
   ?>
   <form>
    <select name="OptionToCompare">
        <option value=0> Equal</option>
        <option value=1> Bigger than</option>
        <option value=2> Smaller than</option>
    </select>
    <input name="PriceToCompareAgainst" type="number"> 
    <button type="submit">Filter</button>

   </form>
    <div class="AllItems">
        <?php
        $productFile = fopen("Products.csv", "r");

        fgets($productFile);

        while(!feof($productFile)){
                $newProductLine=fgets($productFile);
                $oneProductArrayItems = explode(";", $newProductLine);
                if(count($oneProductArrayItems) == 6){

                    if(isset($_GET["OptionToCompare"],$_GET["PriceToCompareAgainst"],)){
                    
                    }
        ?>

                <div class="oneItem">
                    <div><?= $oneProductArrayItems[0] ?></div>
                    <img src="images/<?= $oneProductArrayItems[1] ?>" alt=" <?= $oneProductArrayItems[0] ?>">
                    <div><?= $translations["ProductsPagePrice"] ?> $<?=$oneProductArrayItems[2] ?></div>
                    <div>
                        <?=
                        
                        print ($lang=="en")?$oneProductArrayItems[3]:$oneProductArrayItems[4];
                        ?>
                        </div>
                        <div><?= $translations["StockText"] ?>: <?=$oneProductArrayItems[5] ?></div>
                </div>

        <?php
                }
            }
        ?>
        
    </div>
</body>

</html>