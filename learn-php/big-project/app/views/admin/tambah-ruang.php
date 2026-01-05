<main>
    <section class="content">
        <div class="message">
            <h1>Tambah Ruangan</h1>
        </div>

        <div class="container">
            <div class="title">
                <h3>Tambah Ruangan</h3>
            </div>
            <div class="form">

                <form action="<?= BASEURL; ?>/TambahRuang/tambah" method="POST">
                    <label for="name">Ruangan</label>
                    <input type="text" name="name" id="name" autocomplete="off" autofocus>
                    <label for="place">Gedung</label>
                    <input type="text" name="place" id="place" autocomplete="off">
                    <button type="submit" name="save">Simpan</button>
                </form>
            </div>
        </div>
    </section>
</main>