<div class="container">
    <h2 class="text-center">Добро пожаловать в портал Корочки.есть!</h2>
    <p class="text-center">Портал «Корочки.есть» представляет собой информационную систему для записи на онлайн курсы дополнительного профессионального образования.</p>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div id="carouselExample" class="carousel slide">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="img/image06.jpg" class="d-block w-100" alt="1">
                </div>
                <div class="carousel-item">
                    <img src="img/image11.jpg" class="d-block w-100" alt="2">
                </div>
                <div class="carousel-item">
                    <img src="img/3.jpg" class="d-block w-100" alt="3">
                </div>
                <div class="carousel-item">
                    <img src="img/4.jpg" class="d-block w-100" alt="4">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            </div>
        </div>
    </div>
    <h2 class="text-center p-2">Наши курсы</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4 text-center">
    <?php
        foreach($courses as $row){
            echo '<div class="col">
                <div class="card h-100 shadow">
                <img src="'.$row['photo'].'" height="250px" class="card-img-top" alt="'.$row['course_name'].'">
                <div class="card-body">
                    <h5 class="card-title">'.$row['course_name'].'</h5>
                </div>
                </div>
            </div>';
        }
    ?>
    </div>
    <h2 class="text-center p-2">Почему имеено Корочки.есть?</h2>
    <img src="img/image18.webp" alt="Корочки.есть" class="card-img-top">
</div>