<?php
// API endpoint for autocomplete search
header('Content-Type: application/json');
include('../config.php');

$response = array();

if(isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $search = mysqli_real_escape_string($con, trim($_GET['q']));
    
    // Search in both tables for product names and categories
    $query = "
        SELECT DISTINCT ProductName, Category, FoundID AS ID, Image, 'found' as Type
        FROM foundmaster 
        WHERE ProductName LIKE '%{$search}%' 
        OR Category LIKE '%{$search}%'
        UNION
        SELECT DISTINCT ProductName, Category, LostID AS ID, Image, 'lost' as Type
        FROM lostmaster 
        WHERE ProductName LIKE '%{$search}%' 
        OR Category LIKE '%{$search}%'
        LIMIT 8";
    
    $result = mysqli_query($con, $query);
    
    if($result) {
        while($row = mysqli_fetch_assoc($result)) {
            $response[] = array(
                'id' => $row['ID'],
                'name' => $row['ProductName'],
                'category' => $row['Category'],
                'image' => $row['Image'],
                'type' => $row['Type']
            );
        }
    }
}

echo json_encode($response);
?>
