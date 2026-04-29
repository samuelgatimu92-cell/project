<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];

require_once 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Car Wash Dashboard</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    display:flex;
    min-height:100vh;
    background:#f1f5f9;
}

/* Sidebar */
.sidebar{
    width:240px;
    background:#0f172a;
    color:#fff;
    padding:20px;
}

.sidebar h2{
    font-size:20px;
    color:#38bdf8;
    margin-bottom:20px;
}

.sidebar ul{
    list-style:none;
}

.sidebar ul li{
    padding:12px;
    margin:8px 0;
    background:#1e293b;
    border-radius:8px;
}

/* Main area */
.main{
    flex:1;
    padding:20px;
}

/* Top bar */
.topbar{
    background:#fff;
    padding:15px 20px;
    border-radius:10px;
    margin-bottom:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.topbar h3{
    color:#0f172a;
}

.logout{
    text-decoration:none;
    background:#ef4444;
    color:#fff;
    padding:8px 14px;
    border-radius:8px;
}

/* Welcome */
.welcome{
    margin-bottom:15px;
    color:#0f172a;
}

/* Cards */
.cards{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:20px;
}

.card{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.card h4{
    margin-bottom:10px;
    color:#0f172a;
}

.card p{
    color:#64748b;
}
</style>

</head>

<body>

<div class="sidebar">
    <h2>Car Wash</h2>
    <ul>
        <li>Customers</li>
        <li>Vehicles</li>
        <li>Billing</li>
        <li>Reports</li>
    </ul>
</div>

<div class="main">

    <div class="topbar">
        <h3>Dashboard</h3>
        <a class="logout" href="logout.php">Logout</a>
    </div>

    <div class="welcome">
        Welcome, <?php echo $username; ?>
    </div>

    <div class="cards">
        <div class="card">
            <h4>Customers</h4>
            <p>Register and manage clients</p>
        </div>

        <div class="card">
            <h4>Vehicles</h4>
            <p>Track vehicle records</p>
        </div>

        <div class="card">
            <h4>Bills</h4>
            <p>Generate payments</p>
        </div>
    </div>

</div>

</body>
</html>