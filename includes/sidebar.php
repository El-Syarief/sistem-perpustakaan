<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="<?php echo BASE_URL; ?>dashboard.php" class="brand-link">
        <span class="brand-text font-weight-light">
            Sistem Perpustakaan
        </span>
    </a>

    <div class="sidebar">

        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>dashboard.php" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>pages/anggota.php" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Anggota</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>pages/kategori.php" class="nav-link">
                        <i class="nav-icon fas fa-list"></i>
                        <p>Kategori</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>pages/buku.php" class="nav-link">
                        <i class="nav-icon fas fa-book"></i>
                        <p>Buku</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>pages/peminjaman.php" class="nav-link">
                        <i class="nav-icon fas fa-book-reader"></i>
                        <p>Peminjaman</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>pages/pengembalian.php" class="nav-link">
                        <i class="nav-icon fas fa-undo"></i>
                        <p>Pengembalian</p>
                    </a>
                </li>


                <li class="nav-item">

                    <a href="<?php echo BASE_URL; ?>pages/dokumen.php" class="nav-link">

                        <i class="nav-icon fas fa-folder"></i>

                        <p>Dokumen</p>

                    </a>

                </li>

                

                <!-- MENU LAPORAN -->
                <li class="nav-item has-treeview">

                    <a href="#" class="nav-link">

                        <i class="nav-icon fas fa-print"></i>

                        <p>

                            Laporan

                            <i class="right fas fa-angle-left"></i>

                        </p>

                    </a>

                    

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="<?php echo BASE_URL; ?>pages/laporan_anggota.php" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Anggota</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?php echo BASE_URL; ?>pages/laporan_buku.php" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Buku</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?php echo BASE_URL; ?>pages/laporan_peminjaman.php" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Peminjaman</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?php echo BASE_URL; ?>pages/laporan_pengembalian.php" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Pengembalian</p>
                            </a>
                        </li>

                    </ul>

                </li>

                <?php if ($_SESSION['role'] == "Administrator") { ?>

                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>pages/users.php" class="nav-link">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>Kelola User</p>
                    </a>
                </li>

                <?php } ?>

                <?php if ($_SESSION['role'] == "Administrator") { ?>

                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>pages/backup_database.php" class="nav-link">
                        <i class="nav-icon fas fa-database"></i>
                        <p>Backup Database</p>
                    </a>
                </li>

                <?php } ?>

                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>logout.php" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>

            </ul>

        </nav>

    </div>

</aside>