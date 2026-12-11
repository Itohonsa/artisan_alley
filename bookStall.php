<?php

session_start();

include 'includes/header.php';
require 'db.php';

?>
<h1 class="mb-4">Book a stall</h1>
<div class = "row">
    <div class="col-lg-7"><div class="floorplan">
            <img src = "images/floorplan.png" alt = "floorplan" class="img-fluid rounded shadow">

            <!-- Upper Row Stall buttons -->
            <button class="stall btn btn-success" style="top:42%; left: 16%"
                    onclick="showStall('1', 'Large', '5m x 3m', '75')">S1</button>
            <button class="stall btn btn-success" style="top:42%; left: 35%"
                    onclick="showStall('2', 'Standard', '3m x 2m', '45')">S2</button>
            <button class="stall btn btn-success" style="top:42%; left: 53%"
                    onclick="showStall('3', 'Large', '4.5m x 3m', '70')">S3</button>
            <button class="stall btn btn-success" style="top:42%; left: 70.5%"
                    onclick="showStall('4', 'Compact', '2m x 2m', '30')">S4</button>
            <button class="stall btn btn-success" style="top:42%; left: 86.5%"
                    onclick="showStall('5', 'Standard', '3m x 2m', '45')">S5</button>

            <!-- Lower Row Stall buttons -->
            <button class="stall btn btn-success" style="top:70.5%; left: 16%"
                    onclick="showStall('6', 'Large', '4.5m x 3m', '70')">S6</button>
            <button class="stall btn btn-success" style="top:70.5%; left: 35%"
                    onclick="showStall('7', 'Compact', '2m x 2m', '30')">S7</button>
            <button class="stall btn btn-success" style="top:70.5%; left: 49.6%"
                    onclick="showStall('8', 'Standard', '3m x 2m', '45')">S8</button>
            <button class="stall btn btn-success" style="top:70.5%; left: 67.5%"
                    onclick="showStall('9', 'Medium', '3.5m x 2.5m', '55')">S9</button>
            <button class="stall btn btn-success" style="top:70.5%; left: 86.5%"
                    onclick="showStall('10', 'Large', '4m x 3m', '65')">S10</button>
    </div></div>
    <!-- DETAILS -->
     <div class="col-lg-5">
        <div class="card shadow"><div class="card-body">
                <h2>Stall Details</h2>
                <div id="stallInfo">
                    Click a stall to view details.
                </div>
        </div></div>
        <div class="card mt-3 shadow"><div class="card-body">
                <h5>Status Key</h5>
                <p> 🟢 Available</p>
                <p> 🔴 Booked</p>
                <p> 🟠 Awaiting Payment</p>
        </div></div> 
    </div>
</div>
<style>
    .floorplan{
        position: relative;
        display: inline-block;
    }
    .floorplan img{
        width: 100%;
        height: auto;
        display: block;
    }
    .stall{
        position: absolute;
        transform: translate(-50%, -50%);
        font-weight: bold;
        min-width: 55px;
    }
</style>
<script>
    function showStall(reference, size, dimensions, price){
        document.getElementById('stallInfo').innerHTML = 
        `
            <form action ="bookStallProcess.php" method="POST">
                <input type="hidden" name="stall_reference" value="${reference}">
                <p><strong>Stall</strong> ${reference}</p>
                <p><strong>Dimensions</strong> ${dimensions}</p>
                <p><strong>Price</strong> ${price}</p>
                <label class="form-label">Market Day</label>
                <select name="market_id" class="form-select">
                    <option value="1">Spring Market</option>
                    <option value="2">Summer Market</option>
                    <option value="3">Autumn Market</option>
                </select><br>
                <button class="btn btn-success">Book Stall</button>
            </form>
        `;
    }
</script>
<?php include 'includes/footer.php';?>