<?php

require_once "../config/db.php";
require_once "../includes/header.php";



$visitMonthlySql = "SELECT 
                        YEAR(visit_date) AS visit_year, 
                        MONTH(visit_date) AS visit_month, 
                        COUNT(*) AS total_visits 

                    FROM visits 

                    WHERE visit_date >= DATE_SUB( 
                        CURDATE(), 
                        INTERVAL 5 MONTH 
                    ) 

                    GROUP BY 
                        YEAR(visit_date), 
                        MONTH(visit_date) 

                    ORDER BY 
                        visit_year, 
                        visit_month";

$visitMonthlyResult = mysqli_query(
    $conn,
    $visitMonthlySql
);


$chartLabels = [];
$chartValues = [];


while ($row = mysqli_fetch_assoc($visitMonthlyResult)) {

    $chartLabels[] =
        $row['visit_year'] . '-' .
        str_pad($row['visit_month'], 2, '0', STR_PAD_LEFT);

    $chartValues[] =
        $row['total_visits'];
}

?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="d-flex align-items-center gap-2 mb-4">
    <div class="icon-circle bg-primary-subtle text-primary" style="width:50px;height:50px;">
        <i class="bi bi-bar-chart-line-fill fs-4"></i>
    </div>
    <h2 class="fw-bold mb-0">Healthcare Charts</h2>
</div>


<div class="card border-0 shadow-sm hover-card">

    <div class="card-body">

        <h5 class="fw-semibold mb-4">
            Visits Per Month <span class="text-muted small fw-normal">(Last 6 Months)</span>
        </h5>

        <div style="height: 350px;">
            <canvas id="visitsChart"></canvas>
        </div>

    </div>

</div>


<div class="mt-4">
    <a href="../index.php" class="btn btn-outline-secondary rounded-pill px-4">
        <i class="bi bi-arrow-left me-1"></i> Back to Home
    </a>
</div>


<style>
    .icon-circle {
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .hover-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 1rem 2rem rgba(0,0,0,.1) !important;
    }
</style>


<script>

const labels = <?php echo json_encode($chartLabels); ?>;

const values = <?php echo json_encode($chartValues); ?>;


const ctx = document.getElementById('visitsChart');


new Chart(ctx, {

    type: 'bar',

    data: {

        labels: labels,

        datasets: [{

            label: 'Total Visits',

            data: values,

            backgroundColor: '#0d6efd',
            borderRadius: 6

        }]

    },

    options: {

        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: { display: false }
        },

        scales: {

            y: {

                beginAtZero: true,

                ticks: {

                    stepSize: 1

                }

            }

        }

    }

});

</script>


<?php

require_once "../includes/footer.php";

?>