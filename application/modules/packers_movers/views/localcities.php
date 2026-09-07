<?php
$st = strtolower(str_replace(" ", "-", $city));
include "data/$st.php";
$state = ucwords($state);
?>

<div class="city-coverage-container">
    <?php
    $uniqueCities = array_intersect_key(
        $cities,
        array_unique(array_column($cities, 'nm'))
    );
    $cities = array_values($uniqueCities);
    ?>
    
    <div class="city-coverage-header">
        <h3 class="city-coverage-title">We almost cover all local cities of <span class="highlight-city"><?= $city ?></span>, including</h3>
    </div>
    
    <div class="city-grid">
        <?php
        $cty = $city;
        foreach ($cities as $ct) {
            $link = urlencode(strtolower(str_replace(" ", "-", $ct['nm'])));
            $new_link = "packers-and-movers-in-" . $link . "-" . strtolower(str_replace(" ", "-", $cty));
        ?>
            <div class="city-card-wrapper">
                <a href="<?= site_url('/') . $new_link; ?>" class="city-link">
                    <div class="city-card">
                        <p class="city-name">Packers Movers in <?= $ct['nm'] ?></p>
                    </div>
                </a>
            </div>
        <?php } ?>
    </div>
</div>

<style>
.city-coverage-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.city-coverage-header {
    margin-bottom: 2rem;
    text-align: center;
}

.city-coverage-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 0;
}

.highlight-city {
    color: #e63946;
}

.city-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.city-card-wrapper {
    display: flex;
}

.city-link {
    display: block;
    width: 100%;
    text-decoration: none;
}

.city-card {
    background-color: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 1.25rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.city-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    border-color: #1d4ed8;
}

.city-name {
    color: #333;
    font-size: 1rem;
    font-weight: 500;
    margin: 0;
    transition: color 0.2s ease;
    text-align: center;
    word-break: break-word;
}

.city-card:hover .city-name {
    color: #1d4ed8;
}

@media (min-width: 992px) {
    .city-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 768px) {
    .city-coverage-title {
        font-size: 1.5rem;
    }
    
    .city-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .city-card {
        padding: 1rem;
    }
}
</style>