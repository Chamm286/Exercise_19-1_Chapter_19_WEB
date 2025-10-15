<?php
class ProductDB {
    public static function getProductsByCategory($category_id) {
        $db = Database::getDB();
        
        $query = 'SELECT * FROM products
                  WHERE products.categoryID = :category_id
                  ORDER BY productID';
        $statement = $db->prepare($query);
        $statement->bindValue(':category_id', $category_id);
        $statement->execute();
        $products = $statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        
        return $products;
    }

    public static function getProduct($product_id) {
        $db = Database::getDB();
        
        $query = 'SELECT * FROM products
                  WHERE productID = :product_id';
        $statement = $db->prepare($query);
        $statement->bindValue(':product_id', $product_id);
        $statement->execute();
        $product = $statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        
        return $product;
    }

    public static function deleteProduct($product_id) {
        $db = Database::getDB();
        
        $query = 'DELETE FROM products
                  WHERE productID = :product_id';
        $statement = $db->prepare($query);
        $statement->bindValue(':product_id', $product_id);
        $statement->execute();
        $row_count = $statement->rowCount();
        $statement->closeCursor();
        
        return $row_count;
    }

    public static function addProduct($category_id, $code, $name, $price) {
        $db = Database::getDB();
        
        $query = 'INSERT INTO products
                     (categoryID, productCode, productName, listPrice)
                  VALUES
                     (:category_id, :code, :name, :price)';
        $statement = $db->prepare($query);
        $statement->bindValue(':category_id', $category_id);
        $statement->bindValue(':code', $code);
        $statement->bindValue(':name', $name);
        $statement->bindValue(':price', $price);
        $statement->execute();
        $statement->closeCursor();
        
        return true;
    }

    // NEW FUNCTION: Get product by name (Yêu cầu #6)
    public static function getProductByName($product_name) {
        $db = Database::getDB();
        
        $query = 'SELECT * FROM products
                  WHERE productName = :product_name';
        $statement = $db->prepare($query);
        $statement->bindValue(':product_name', $product_name);
        $statement->execute();
        $product = $statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        
        return $product;
    }
}
?>