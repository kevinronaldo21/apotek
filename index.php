<?php require_once('Connections/karya_husada.php'); ?>
<?php
// *** Validate request to login to this site.
if (!isset($_SESSION)) {
  session_start();
}

$loginFormAction = $_SERVER['PHP_SELF'];
if (isset($_GET['accesscheck'])) {
  $_SESSION['PrevUrl'] = $_GET['accesscheck'];
}

if (isset($_POST['search'])) {
  $loginUsername=$_POST['search'];
  $password=$_POST['search'];
  $MM_fldUserAuthorization = "";
  $MM_redirectLoginSuccess = "halaman_utama.php";
  $MM_redirectLoginFailed = "index.php";
  $MM_redirecttoReferrer = false;
  mysql_select_db($database_karya_husada, $karya_husada);
  
  $LoginRS__query=sprintf("SELECT Username, Password FROM admin WHERE Username='%s' AND Password='%s'",
    get_magic_quotes_gpc() ? $loginUsername : addslashes($loginUsername), get_magic_quotes_gpc() ? $password : addslashes($password)); 
   
  $LoginRS = mysql_query($LoginRS__query, $karya_husada) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);
  if ($loginFoundUser) {
     $loginStrGroup = "";
    
    //declare two session variables and assign them
    $_SESSION['MM_Username'] = $loginUsername;
    $_SESSION['MM_UserGroup'] = $loginStrGroup;	      

    if (isset($_SESSION['PrevUrl']) && false) {
      $MM_redirectLoginSuccess = $_SESSION['PrevUrl'];	
    }
    header("Location: " . $MM_redirectLoginSuccess );
  }
  else {
    header("Location: ". $MM_redirectLoginFailed );
  }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Apotik Karya Husada Perdagangan</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<link href="my.css" rel="stylesheet" type="text/css" />
<link href="menu.css" rel="stylesheet" type="text/css" />
<!--[if lt IE 7]>
<style type="text/css" media="screen">
#menuh{float:none;}
body{behavior:url(csshover.htc); font-size:75%;}
#menuh ul li{float:left; width: 100%;}
#menuh a{height:1%;font:normal 1em/1.6em "Trebuchet MS", helvetica, arial, sans-serif;}
</style>
<![endif]-->
<style type="text/css">
<!--
.style1 {color: #000000}
-->
</style>
</head>
<body>
<div id="container">
  <div id="top">
    <p><a href="http://www.free-css.com/"></a> | <a href="http://www.free-css.com/"></a></p>
    <h1>SELAMAT DATANG ADMIN  </h1>
  </div>
  <div id="menuh-container">
    <div id="menuh">
      <ul>
        <li><a href="index.php" class="top_parent">BERANDA</a>
        </li>
      </ul>
	  <ul>
        <li><a href="daftar_nama_obat.php" class="top_parent"> NAMA OBAT</a>        </li>
      </ul>
	  <ul>
        <li><a href="struktur.php" class="top_parent">&nbsp;STRUKTUR</a>
        </li>
      </ul>
      <ul>
        <li><a href="sejarah.php" class="top_parent">&nbsp;SEJARAH</a>
        </li>
      </ul>
      <ul>
        <li><a href="login.php" class="top_parent">&nbsp;LOGIN</a> </li>
      </ul>
    </div>
  </div>
  <div id="content">
    <h2>Welcome To Apotik Karya Husada </h2>
    <blockquote>
      <h2 class="byline">1. Obat Batuk </h2>
      <div class="entry">
        <table width="271" height="300" border="1">
          <tr>
            <td width="217" bordercolor="#FF0000" bgcolor="#00CCFF"><h5 align="center" itemprop="name headline"><a href="https://obatbatukanak.blogspot.com/2014/11/obat-batuk-actifed-plus-120-ml.html" title="Obat Batuk Actifed Plus 120 ML Komposisi dan  Efek Samping" class="style1" rel="bookmark" itemprop="url mainEntityOfPage">Obat Batuk Actifed Plus 120 ML</a></h5></td>
            <td width="9" rowspan="3" bordercolor="#FF0000" bgcolor="#00CCFF">&nbsp;</td>
            <td width="210" bordercolor="#FF0000" bgcolor="#00CCFF"><h5 align="center" class="style1">Bisolvon Obat Batuk Syrup Extra </h5></td>
          </tr>
          <tr>
            <td><div align="center"><img src="Gambar Untuk Web/Obat/Obat+Batuk+Actife.jpg" alt="" width="106" height="128" /></div></td>
            <td><div align="center"><img src="Gambar Untuk Web/Obat/10031037_1.jpg" alt="" width="132" height="155" /></div></td>
          </tr>
          <tr>
            <td bordercolor="#FF0000" bgcolor="#FFFF00"><div align="center"><a href="detail_obat_batuk.php">Detail Obat</a> </div></td>
            <td bordercolor="#FF0000" bgcolor="#FFFF00"><div align="center"><a href="detail_obat_bisolvon.php">Detail Obat</a> </div></td>
          </tr>
        </table>
         <h2>2. Obat Lambung </h2>
        <table width="329" height="300" border="1">
          <tr>
            <td width="208" bordercolor="#FFFF00" bgcolor="#00CCFF"><h3 align="center" class="style1"><span id="12_Sanmag_Sirup">Sanmag Sirup</span></h3></td>
            <td width="11" rowspan="3" bordercolor="#FFFF00" bgcolor="#00CCFF">&nbsp;</td>
            <td width="227" bordercolor="#FFFF00" bgcolor="#00CCFF"><h5 align="center" itemprop="name headline"><a href="https://komposisiproduk.blogspot.com/2015/02/obat-maag-obat-sakit-asam-lambung.html" class="style1" itemprop="url">Lambucid 100 ml</a></h5></td>
          </tr>
          <tr>
            <td><div align="center"><img src="Gambar Untuk Web/Obat/sanmag.jfif" alt="" width="136" height="147" /></div></td>
            <td><div align="center"><img src="Gambar Untuk Web/Obat/Lambucid.jpg" alt="" width="112" height="141" /></div></td>
          </tr>
          <tr>
            <td bordercolor="#FF0000" bgcolor="#FFFF00"><div align="center"><a href="detail_obat_bisolvon.php">Detail Obat</a></div></td>
            <td bordercolor="#FF0000" bgcolor="#FFFF00"><div align="center"><a href="detail_obat_lambucid.php">Detail Obat</a></div></td>
          </tr>
        </table>
      </div>
    </blockquote>
  </div>
  <div id="footer"> <a href="http://www.free-css.com/">homepage</a> | <a href="mailto:denise@mitchinson.net">contact</a> | <a href="http://validator.w3.org/check?uri=referer">html</a> | <a href="http://jigsaw.w3.org/css-validator">css</a> | &copy; 2025 Anyone | Design by <a href="http://www.mitchinson.net"> Kevi Napitupulu </a> | This work is licensed under a <a rel="license" href="http://creativecommons.org/licenses/by/3.0/">Creative Commons Attribution 3.0 License</a> </div>
</div>
</body>
</html>
