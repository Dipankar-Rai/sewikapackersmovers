<div class="container cityfrom">

    <!-- Section Heading -->
    <div class="row">
        <div class="col-12">
            <span class="cityfrom-heading">
                Our popular routes from <?= ucwords($city) ?>
            </span>
        </div>
    </div>

    <div class="row mt-4">
        <?php
        $ct = array(
            "Mumbai","Delhi","Bangalore","Chennai","Kolkata","Hyderabad","Pune","Ahmedabad",
            "Surat","Jaipur","Lucknow","Kanpur","Nagpur","Visakhapatnam","Indore","Thane",
            "Bhopal","Patna","Vadodara","Ghaziabad","Ludhiana","Agra","Nashik","Faridabad",
            "Meerut","Rajkot","Varanasi","Srinagar","Aurangabad","Dhanbad","Amritsar",
            "Allahabad","Ranchi","Coimbatore","Jabalpur","Gwalior","Vijayawada","Jodhpur",
            "Madurai","Raipur","Kota","Salem","Guwahati","Mysore","Tiruchirappalli",
            "Bareilly","Moradabad","Jalandhar","Bhubaneswar","Gurgaon","Noida","Kochi",
            "Muradnagar","Aligarh","Bulandshahr","Hapur","Haldwani","Udaipur","Shillong",
            "Jammu","Gorakhpur","Alwar","Bilaspur","Nellore","Howrah","Dehradun","Haridwar",
            "Puducherry","Warangal","Ujjain","Tirupati","Rourkela"
        );

        $ct = array_diff($ct, array($city));

        foreach ($ct as $c) {
            $flink = strtolower(str_replace(' ', '-', $city));
            $tlink = strtolower(str_replace(' ', '-', $c));
        ?>
            <div class="col-sm-4 col-md-3 mb-2">
                <a href="<?= site_url("packers-movers-from-$flink-to-$tlink") ?>">
                    <p class="small">
                        Packers movers from <span><?= ucwords($city) ?> to <?= $c ?></span>
                    </p>
                </a>
            </div>
        <?php } ?>
    </div>
</div>
<style>
    .cityfrom {
    padding: 40px 0;
}

.cityfrom-heading {
    display: inline-block;
    font-size: 20px;
    font-weight: 600;
    color: #000;
    position: relative;
    padding-bottom: 8px;
}

.cityfrom-heading::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 60px;
    height: 3px;
    background-color: #c12c19; /* accent color */
    border-radius: 2px;
}

/* Route cards */
.cityfrom a {
    text-decoration: none;
}

.cityfrom p {
    background: #f8f9fa;
    padding: 10px 12px;
    margin: 0;
    font-size: 14px;
    color: #000;
    border-radius: 6px;
    border: 1px solid #e5e5e5;
    transition: all 0.3s ease;
}

.cityfrom p span {
    font-weight: 500;
    color: #0a74bc; /* primary color */
}

/* Hover effect */
.cityfrom a:hover p {
    background-color: #c12c19;
    color: #fff;
    border-color: #c12c19;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

.cityfrom a:hover p span {
    color: #fff;
}

/* Responsive tweaks */
@media (max-width: 768px) {
    .cityfrom-heading {
        font-size: 18px;
    }

    .cityfrom p {
        font-size: 13px;
        padding: 9px 10px;
    }
}
</style>