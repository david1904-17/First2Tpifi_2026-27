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
        <option value=0 <?= (isset($_GET["OptionToCompare"]) && $_GET["OptionToCompare"] == 0)? "selected" : "" ?>> Equal</option>
        <option value=1 <?= (isset($_GET["OptionToCompare"]) && $_GET["OptionToCompare"] == 1) ? "selected" : "" ?>> Bigger than</option>
        <option value=2 <?= (isset($_GET["OptionToCompare"]) && $_GET["OptionToCompare"] == 2) ? "selected" : "" ?>> Smaller than</option>
    </select>
    <input name="PriceToCompareAgainst" type="number" step="0.01" value="<?= (isset($_GET["PriceToCompareAgainst"])) ? $_GET["PriceToCompareAgainst"] : "" ?>"> 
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
                    
                    $bDisplayItem = true;

                    if(isset($_GET["OptionToCompare"],$_GET["PriceToCompareAgainst"],)){
                    
                        if($_GET["OptionToCompare"]==0){
                            //print("Comparing item prices<br>");
                            //print($oneProductArrayItems[2]);
                            //print("Comparing against:".$_GET["PriceToCompareAgainst"]);
                            
                            if($oneProductArrayItems[2]!=$_GET["PriceToCompareAgainst"]){
                                $bDisplayItem = false;
                                //print("SUCCESS - HIDE THIS ITEM");
                            }
                                
                        }
                        if($_GET["OptionToCompare"]==1){
                                if($oneProductArrayItems[2]<$_GET["PriceToCompareAgainst"])
                                $bDisplayItem = false;
                            
                        }
                        if($_GET["OptionToCompare"]==2){
                                if($oneProductArrayItems[2]>$_GET["PriceToCompareAgainst"])
                                $bDisplayItem = false;
                            
                        }
                    }


                    if($bDisplayItem){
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
            }
        ?>
        
    </div>
</body>

</html>