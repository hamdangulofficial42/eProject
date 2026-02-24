<?php
session_start();
if(isset($_SESSION['name'])==null){
    echo "<script>location.replace='login.php'</script>";
}
include ('connection.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Dani Admin Dashboard</title>
    
    
    
    <link rel="shortcut icon" href="./assets/compiled/svg/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACEAAAAiCAYAAADRcLDBAAAEs2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIKICAgIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgZXhpZjpQaXhlbFhEaW1lbnNpb249IjMzIgogICBleGlmOlBpeGVsWURpbWVuc2lvbj0iMzQiCiAgIGV4aWY6Q29sb3JTcGFjZT0iMSIKICAgdGlmZjpJbWFnZVdpZHRoPSIzMyIKICAgdGlmZjpJbWFnZUxlbmd0aD0iMzQiCiAgIHRpZmY6UmVzb2x1dGlvblVuaXQ9IjIiCiAgIHRpZmY6WFJlc29sdXRpb249Ijk2LjAiCiAgIHRpZmY6WVJlc29sdXRpb249Ijk2LjAiCiAgIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiCiAgIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiPgogICA8eG1wTU06SGlzdG9yeT4KICAgIDxyZGY6U2VxPgogICAgIDxyZGY6bGkKICAgICAgc3RFdnQ6YWN0aW9uPSJwcm9kdWNlZCIKICAgICAgc3RFdnQ6c29mdHdhcmVBZ2VudD0iQWZmaW5pdHkgRGVzaWduZXIgMS4xMC4xIgogICAgICBzdEV2dDp3aGVuPSIyMDIyLTAzLTMxVDEwOjUwOjIzKzAyOjAwIi8+CiAgICA8L3JkZjpTZXE+CiAgIDwveG1wTU06SGlzdG9yeT4KICA8L3JkZjpEZXNjcmlwdGlvbj4KIDwvcmRmOlJERj4KPC94OnhtcG1ldGE+Cjw/eHBhY2tldCBlbmQ9InIiPz5V57uAAAABgmlDQ1BzUkdCIElFQzYxOTY2LTIuMQAAKJF1kc8rRFEUxz9maORHo1hYKC9hISNGTWwsRn4VFmOUX5uZZ36oeTOv954kW2WrKLHxa8FfwFZZK0WkZClrYoOe87ypmWTO7dzzud97z+nec8ETzaiaWd4NWtYyIiNhZWZ2TvE946WZSjqoj6mmPjE1HKWkfdxR5sSbgFOr9Ll/rXoxYapQVik8oOqGJTwqPL5i6Q5vCzeo6dii8KlwpyEXFL519LjLLw6nXP5y2IhGBsFTJ6ykijhexGra0ITl5bRqmWU1fx/nJTWJ7PSUxBbxJkwijBBGYYwhBgnRQ7/MIQIE6ZIVJfK7f/MnyUmuKrPOKgZLpEhj0SnqslRPSEyKnpCRYdXp/9++msneoFu9JgwVT7b91ga+LfjetO3PQ9v+PgLvI1xkC/m5A+h7F32zoLXug38dzi4LWnwHzjeg8UGPGbFfySvuSSbh9QRqZ6H+Gqrm3Z7l9zm+h+iafNUV7O5Bu5z3L/wAdthn7QIme0YAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAJTSURBVFiF7Zi9axRBGIefEw2IdxFBRQsLWUTBaywSK4ubdSGVIY1Y6HZql8ZKCGIqwX/AYLmCgVQKfiDn7jZeEQMWfsSAHAiKqPiB5mIgELWYOW5vzc3O7niHhT/YZvY37/swM/vOzJbIqVq9uQ04CYwCI8AhYAlYAB4Dc7HnrOSJWcoJcBS4ARzQ2F4BZ2LPmTeNuykHwEWgkQGAet9QfiMZjUSt3hwD7psGTWgs9pwH1hC1enMYeA7sKwDxBqjGnvNdZzKZjqmCAKh+U1kmEwi3IEBbIsugnY5avTkEtIAtFhBrQCX2nLVehqyRqFoCAAwBh3WGLAhbgCRIYYinwLolwLqKUwwi9pxV4KUlxKKKUwxC6ZElRCPLYAJxGfhSEOCz6m8HEXvOB2CyIMSk6m8HoXQTmMkJcA2YNTHm3congOvATo3tE3A29pxbpnFzQSiQPcB55IFmFNgFfEQeahaAGZMpsIJIAZWAHcDX2HN+2cT6r39GxmvC9aPNwH5gO1BOPFuBVWAZue0vA9+A12EgjPadnhCuH1WAE8ivYAQ4ohKaagV4gvxi5oG7YSA2vApsCOH60WngKrA3R9IsvQUuhIGY00K4flQG7gHH/mLytB4C42EgfrQb0mV7us8AAMeBS8mGNMR4nwHamtBB7B4QRNdaS0M8GxDEog7iyoAguvJ0QYSBuAOcAt71Kfl7wA8DcTvZ2KtOlJEr+ByyQtqqhTyHTIeB+ONeqi3brh+VgIN0fohUgWGggizZFTplu12yW8iy/YLOGWMpDMTPXnl+Az9vj2HERYqPAAAAAElFTkSuQmCC" type="image/png">
    


  <link rel="stylesheet" href="./assets/compiled/css/app.css">
  <link rel="stylesheet" href="./assets/compiled/css/app-dark.css">
  <link rel="stylesheet" href="./assets/compiled/css/iconly.css">

  <script>
    window.onpageshow=function(event){
        if(event.persisted){
            window.location.reload();
        }
    }
  </script>
</head>

<body>
    <script src="assets/static/js/initTheme.js"></script>
    <div id="app">
        <div id="sidebar">
         <div class="sidebar-wrapper active">
    <div class="sidebar-header p-4 pb-0">

    <!-- Logo + Administrator Text -->
    <div class="d-flex align-items-center justify-content-center gap-3 mb-3">

        <!-- Logo -->
         <a href="index.php"><img src="logo.png" alt="Logo" class="img-fluid" style="width:60px; height:60px; border-radius: 50%; border: 1px solid darkblue;"></a>
        

        <!-- Text -->
        <div>
            <a href="index.php" class="text-decoration-none">
                <h4 class="mb-0">Administrator</h4>
            <h6 class="text-muted mb-0">Dashboard</h6>
            </a>
            
        </div>

    </div>

    <!-- Session Name + Theme Toggle -->
    <div class="d-flex justify-content-between align-items-center">

        <!-- Session User Name -->
        <h3 class="mb-0 ms-3">
            <?php echo $_SESSION['name']; ?>
        </h3>

        <!-- Theme Toggle (White / Black) -->
        <div class="form-check form-switch m-0">
            <input 
                class="form-check-input" 
                type="checkbox" 
                id="toggle-dark"
                style="cursor:pointer; transform: scale(0.5);">
        </div>

    </div>

</div>


    
    <div class="sidebar-menu">
        <ul class="menu mt-0">

            <li class="sidebar-title">Interfaces</li>


            <li class="sidebar-item  has-sub">

                <a href="#" class='sidebar-link'>
                    <span>Publisher</span>
                </a>

                <ul class="submenu">

                    <li class="submenu-item">
                        <a href="add_publisher.php" class="submenu-link">Add Publisher</a>
                    </li>
                    
                    <li class="submenu-item  ">
                        <a href="view_publisher.php" class="submenu-link">View Publisher</a> 
                    </li>

                </ul>
            </li>

            
            <li class="sidebar-item  has-sub">

                <a href="#" class='sidebar-link'>
                    <span>Books</span>
                </a>

                <ul class="submenu">

                    <li class="submenu-item  ">
                        <a href="add_book.php" class="submenu-link">Add Book</a>
                    </li>

                    <li class="submenu-item  ">
                        <a href="view_books.php" class="submenu-link">View Books</a>
                    </li>

                </ul>
            </li>

            
            <li class="sidebar-item  has-sub">

                <a href="#" class='sidebar-link'>
                    <span>Competition</span>
                </a>

                <ul class="submenu">

                    <li class="submenu-item">
                        <a href="add_competition.php" class="submenu-link">Add Competitions</a>
                    </li>
                    
                    <li class="submenu-item">
                        <a href="view_competition.php" class="submenu-link">View Competitions</a>
                    </li>

                </ul>
            </li>
            
            
            <li class="sidebar-title">Users & Roles</li>

            <li class="sidebar-item">

                <a href="view_users.php" class='sidebar-link'>
                    <span>View Users</span>
                </a>

            </li>

            <li class="sidebar-item">

                        <a href="view_participant.php" class="sidebar-link">
                            <span>View Participants</span>
                        </a>

            </li>

            <li class="sidebar-item">

                <a href="orders.php" class='sidebar-link'>
                    <span>View All Orders</span>
                </a>

            </li>

            <li class="sidebar-item  has-sub">

                <a href="#" class='sidebar-link'>
                    <span>Subscription</span>
                </a>

                <ul class="submenu">

                    <li class="submenu-item  ">
                        <a href="add_subscription.php" class="submenu-link">Add Subscription</a>
                    </li>

                    <li class="submenu-item  ">
                        <a href="view_subscription.php" class="submenu-link">View Subscription</a>
                    </li>

                </ul>
            </li>


                <!-- <li class="sidebar-title">Authentication</li> -->
            
            <!-- <li
                class="sidebar-item  ">
                <a href="login.php" class="sidebar-link">Login</a>
            </li>
            
            <li
                class="sidebar-item  ">
                <a href="register.php" class="sidebar-link">Register</a>
            </li> -->
            
            <li
                class="sidebar-item  ">
                <a href="logout.php" class="btn btn-primary ms-3">Logout</a>
            </li>
            
        </ul>
    </div>
</div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>