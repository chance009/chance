 <?php 
 session_start(); 

 if(!isset($_SESSION["access_admin_page"]) || $_SESSION["access_admin_page"] != true)
    {
          echo "you are not allowed to access this page <a href='login.html'>Please login</a>";
        exit;
    } 
$location = $_GET["location"] ?? "kigali"; 
$url="https://api.weatherapi.com/v1/current.json?key=26d14a2e275744a1a08193244261303&q=".$location."&aqi=no";
$response =file_get_contents($url);  
$data =json_decode($response, true);  
 ?>  
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>weather app</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body
    {
        text-align: center;

    }
    .logout-link {
  color: #fff;
  background-color: #2d8cf0 ;
  padding: 8px 14px;
  text-decoration: none;
  border-radius: 5px;
  font-weight: bold;
}

.logout-link:hover {
  background-color: #2d8cf0 ;
}
    </style>
 </head>
 <body>
<!-- Tailwind CDN -->

<div style="margin:auto;"  class="bg-white shadow-2xl rounded-2xl p-6 w-[90%] max-w-md">

    <!-- Search Form -->
    <form method="get" class="flex flex-col sm:flex-row gap-3 mb-6">
        <input 
            type="text" 
            name="location" 
            placeholder="Enter city..." 
            class="flex-1 p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
        >
        <input 
            type="submit" 
            value="Search" 
            class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition cursor-pointer"
        >
    </form>

    <!-- Weather Card -->
    <div class="text-center">

        <h2 class="text-2xl font-bold text-gray-800">
            <?php echo $data["location"]["country"]; ?>
        </h2>

        <p class="text-gray-500 mb-3">
            <?php echo $data["location"]["region"]; ?>
        </p>

        <img 
            src="<?php echo $data["current"]["condition"]["icon"]; ?>" 
            class="mx-auto w-20"
        >

        <div class="text-5xl font-extrabold text-gray-800 my-3">
            <?php echo $data["current"]["temp_c"]; ?>°C
        </div>

        <p class="text-gray-600 mb-4">
            <?php echo $data["current"]["condition"]["text"]; ?>
        </p>

        <!-- Info Section -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">

            <div class="bg-gray-100 p-3 rounded-lg">
                <p class="font-semibold">Last Updated</p>
                <p><?php echo $data["current"]["last_updated"]; ?></p>
            </div>

            <div class="bg-gray-100 p-3 rounded-lg">
                <p class="font-semibold">Condition</p>
                <p><?php echo $data["current"]["condition"]["text"]; ?></p>
            </div>

        </div>

    </div>
    <a href="logout.php" class="logout-link">Logout</a>
</div>
 </body>
 </html>
 