<nav class="main-header navbar navbar-expand navbar-white navbar-light">

<ul class="navbar-nav">

<li class="nav-item">
<a class="nav-link" data-widget="pushmenu" href="#">
<i class="fas fa-bars"></i>
</a>
</li>

</ul>

<ul class="navbar-nav ml-auto">

<li class="nav-item">
<div class="text-right">
    <span style="font-size:18px; font-weight:600;">
        <?= $_SESSION['nama']; ?>
    </span><br>

    <?php if ($_SESSION['role'] == "Administrator") { ?>
        <span class="badge badge-danger" style="font-size:13px; padding:6px 10px;">
            Administrator
        </span>
    <?php } else { ?>
        <span class="badge badge-primary" style="font-size:13px; padding:6px 10px;">
            Petugas
        </span>
    <?php } ?>
</div>
</li>

</ul>

</nav>