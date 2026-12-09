<?php

include "ad_ceksesi.php";


// =====================================================
// HALAMAN YANG DIMINTA
// =====================================================

$page = $_GET['page'] ?? 'dashboard';


// =====================================================
// DEFAULT
// =====================================================

$file = 'ad_dashboard.php';


// =====================================================
// ROUTING
// =====================================================

switch ($page) {


    // =================================================
    // DASHBOARD
    // =================================================

    case 'dashboard':

        $file = 'ad_dashboard.php';

        break;


    // =================================================
    // PROMOSI
    // =================================================

    case 'dt_promosi':

        $file = 'ad_promosi/dt_promosi.php';

        break;


    case 'tambah_promosi':

        $file = 'ad_promosi/tambah_promosi.php';

        break;


    case 'edit_promosi':

        $file = 'ad_promosi/edit_promosi.php';

        break;


    case 'hapus_promosi':

        $file = 'ad_promosi/hapus_promosi.php';

        break;


    // =================================================
    // INFORMASI KAMAR
    // =================================================

    case 'dt_informasikamar':

        $file = 'ad_informasikamar/dt_informasikamar.php';

        break;


    case 'tambah_informasikamar':

        $file = 'ad_informasikamar/tambah_informasikamar.php';

        break;


    case 'edit_informasikamar':

        $file = 'ad_informasikamar/edit_informasikamar.php';

        break;


    case 'hapus_informasikamar':

        $file = 'ad_informasikamar/hapus_informasikamar.php';

        break;


    // =================================================
    // DATA PEGAWAI
    // =================================================

    case 'dt_datapegawai':

        $file = 'ad_datapegawai/dt_datapegawai.php';

        break;


    case 'tambah_datapegawai':

        $file = 'ad_datapegawai/tambah_datapegawai.php';

        break;


    case 'edit_datapegawai':

        $file = 'ad_datapegawai/edit_datapegawai.php';

        break;


    case 'hapus_datapegawai':

        $file = 'ad_datapegawai/hapus_datapegawai.php';

        break;


    // =================================================
    // REVIEW
    // =================================================

    case 'dt_review':

        $file = 'ad_review/dt_review.php';

        break;


    case 'detail_review':

        $file = 'ad_review/detail_review.php';

        break;


    case 'hapus_review':

        $file = 'ad_review/hapus_review.php';

        break;


    // =================================================
    // PROFIL ADMIN
    // =================================================

    case 'ad_profil':

        $file = 'ad_profil.php';

        break;


    // =================================================
    // LOGOUT
    // =================================================

    case 'logout':

        header("Location: ../logout.php");

        exit;


    // =================================================
    // JIKA PAGE TIDAK DITEMUKAN
    // =================================================

    default:

        $file = 'ad_dashboard.php';

        break;
}


// =====================================================
// TEMPLATE ADMIN
// =====================================================

require 'ad_sidebar.php';

require $file;

?>