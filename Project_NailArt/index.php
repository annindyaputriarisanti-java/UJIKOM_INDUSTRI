<?php include 'header.php'; ?>

<section class="hero text-white text-center d-flex align-items-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Elegant Nail Art Studio</h1>
        <p class="lead">Nail Art modern untuk tampil lebih percaya diri dan stylish.</p>
        <a href="produk.php" class="btn btn-light btn-lg mt-3">Lihat Produk</a>
    </div>
</section>

<section class="container py-5">
    <h2 class="text-center mb-4">Produk Nail Art</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow">
                <img src="nail1.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Soft Pink Nails</h5>
                    <p class="card-text">Desain feminim dan elegan.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal1">
                        Detail
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <img src="nail2.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Luxury Gold Nails</h5>
                    <p class="card-text">Tampilan mewah untuk acara spesial.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal2">
                        Detail
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <img src="nail3.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Cute Korean Nails</h5>
                    <p class="card-text">Style Korea yang lucu dan trendy.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal3">
                        Detail
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Testimoni</h2>

        <div class="row">
            <div class="col-md-4">
                <div class="card p-3 shadow">
                    <p>"Pelayanannya bagus dan hasil nail art sangat rapi!"</p>
                    <h6>- Aulia</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 shadow">
                    <p>"Desainnya aesthetic banget dan tahan lama."</p>
                    <h6>- Nindy</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 shadow">
                    <p>"Recommended untuk anak muda yang suka fashion."</p>
                    <h6>- Salsa</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal fade" id="modal1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Soft Pink Nails</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Nail art elegan warna pink pastel cocok untuk remaja.
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal2">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Luxury Gold Nails</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Desain glamor dengan sentuhan warna emas premium.
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal3">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Cute Korean Nails</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Desain Korea dengan warna lucu dan trendy.
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>