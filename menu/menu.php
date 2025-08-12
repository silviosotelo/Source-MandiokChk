    <div class="header navbar navbar-inverse ">
      <div class="navbar-inner">
        <div class="header-seperation">
          <ul class="nav pull-left notifcation-center visible-xs visible-sm">
            <li class="dropdown">
              <a href="#main-menu" data-webarch="toggle-left-side">
                <i class="material-icons">menu</i>
              </a>
            </li>
          </ul>

          <ul class="nav pull-right notifcation-center">
            
            <li class="dropdown visible-xs visible-sm">
              <a href="account/logout/">
                <!-- <i class="material-icons">chat</i> -->
                <i class="fa fa-sign-out" aria-hidden="true"></i>
              </a>
            </li>
          </ul>
        </div>
        <div class="header-quick-nav">
          <div class="pull-left">
            <ul class="nav quick-section">
              <li class="quicklinks">
                <a href="#" class="" id="layout-condensed-toggle">
                  <i class="material-icons">menu</i>
                </a>
              </li>
            </ul>
            <ul class="nav quick-section">        
              <li class="quicklinks"> <span class="h-seperate"></span></li>
              <li class="quicklinks">
                <a href="#" class="" id="my-task-list" data-placement="bottom" data-content='' data-toggle="dropdown" data-original-title="Notifications">
<!--                   <i class="material-icons">notifications_none</i>
                  <span class="badge badge-important bubble-only">1</span> -->
                </a>
              </li>
            </ul>
          </div>
          <div id="notification-list" style="display:none">
            <div style="width:300px">
              <div class="notification-messages info">
                <div class="user-profile">
                  <img src="<?php echo $_SERVER['DOCUMENT ROOT'].'/assets/img/profile.jpg'; ?>" width="28" height="28">
                </div>
                <div class="message-wrapper">
                  <div class="heading">
                    MandiokChk
                  </div>
                  <div class="description">
                    
                  </div>
                  <div class="date pull-left">
                    00:00
                  </div>
                </div>
                <div class="clearfix"></div>
              </div>
            </div>
          </div>
          <div class="pull-right">
            <div class="chat-toggler sm">
<!--               <div class="profile-pic">
                <img src="assets/img/usergodchecker.jpg" width="20" height="20" />
                <div class="availability-bubble online"></div>
              </div> -->
            </div>
            <ul class="nav quick-section ">
              <li class="quicklinks" id="creditos">
                
            <a data-toggle="dropdown" class="dropdown-toggle  pull-right ">
              <?php 
              echo "Creditos:   " . $credits; 
              ?>
            </a>
              </li>
            </ul>
            <ul class="nav quick-section ">
              <li class="quicklinks">
                <a data-toggle="dropdown" class="dropdown-toggle  pull-right " href="#" id="user-options">
                  <i class="material-icons">tune</i>
                </a>
                <ul class="dropdown-menu  pull-right" role="menu" aria-labelledby="user-options">
                  <!-- <li><a tabindex="-1" href="#" class="main-link"><i class="fa fa-edit fa-lg"></i> Perfil</a></li> -->
                  <li>
                    <?php   $date = date("d/m/Y"); echo '<li><a tabindex="-1" href="#" class="main-link"><i class="fa fa-calendar fa-lg"></i> Sesión: '.$date.'</li></a>';?>
                  </li>
                  <li><a tabindex="-1" href="#" class="main-link"><i class="fa fa-eye fa-lg"></i>IP: <?php 
                                      $ip = '';



if (getenv('HTTP_CLIENT_IP')) {
  $ip = getenv('HTTP_CLIENT_IP');
} elseif (getenv('HTTP_X_FORWARDED_FOR')) {
  $ip = getenv('HTTP_X_FORWARDED_FOR');
} elseif (getenv('HTTP_X_FORWARDED')) {
  $ip = getenv('HTTP_X_FORWARDED');
} elseif (getenv('HTTP_FORWARDED_FOR')) {
  $ip = getenv('HTTP_FORWARDED_FOR');
} elseif (getenv('HTTP_FORWARDED')) {
  $ip = getenv('HTTP_FORWARDED');
} else {
  // Método por defecto de obtener la IP del usuario
  // Si se utiliza un proxy, esto nos daría la IP del proxy
  // y no la IP real del usuario.
  $ip = $_SERVER['REMOTE_ADDR'];
}

// if(strlen($ip) == 32){
  
// $ip   = gethostbyname('www.example.com');
// $long = ip2long($ip);

// echo $ip   . "\n";           // 192.0.34.166
// echo $long . "\n";           // -1073732954
// printf("%u\n", ip2long($ip)); // 3221234342
// }
// if ($long == -1 || $long === FALSE) {
//     echo 'I';
// } else {
// }

$_SESSION['ipx'] = $ip;
                   
// $ip = long2ip($ip);
echo $ip;
                  ?></a></li> 
                  <li><a tabindex="-1" href="#" class="main-link"><i class="fa fa-credit-card fa-lg"></i> <?php echo $credits;?> Creditos</a></li>
                  <!-- <li>
                    <?php if($admin==1){ ?><li><a tabindex="-1" href="<?php echo $_SERVER['DOCUMENT ROOT'].'/adminpanel/'; ?>" class="theme-setting"><i class="fa fa-cogs fa-lg"></i> Admin Panel</a></li><?php } ?>
                  </li> -->
                  <li class="divider"></li>
                  <li>
                    <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/account/logout/'; ?>"><i class="material-icons">power_settings_new</i>&nbsp;&nbsp;Log Out</a>
                  </li>
                </ul>
              </li>
            </ul>
              

          </div>

        </div>

      </div>

    </div>

<div class="page-container row">

<!-- CSSS-->
      <div class="page-sidebar " id="main-menu">

        <div class="page-sidebar-wrapper scrollbar-dynamic" id="main-menu-wrapper">
          <div class="user-info-wrapper sm">
            
            <div class="user-info sm" style="margin-top: 10px;">
            <div style="display: block; margin: auto; position: left;">
              
            <img style="display: block;" id="logo-menu" src="<?php echo $_SERVER['DOCUMENT ROOT'].'/assets/img/profile.jpg'; ?>" width="80" height="80" >
          
            </div>
              <div class="username"><?php
            include('head.php');
            ?><?php
            $email = strtoupper($email);
            $email = explode("@",$email);
            $email = explode(".",$email[0]);
            echo ''.$email[0].'';
            ?> 
            <!-- <span class="badge badge-danger m-left-xs bounceIn animation-delay4"><?php echo $type;?></span> -->
          </div>
          <div>
            <?php if($type == 'Free User'): ?>
            <span class="badge badge-danger m-left-xs bounceIn animation-delay4 free" id="free"><?php echo $type;?></span>
          <?php endif; ?>

            <?php if($type == 'SuperAdmin'): ?>
            <span class="badge badge-danger m-left-xs bounceIn animation-delay4 admin" id="admin" style="background-color: transparent; color: whitesmoke;"><?php echo $type;?></span>
          <?php endif; ?>

            <?php if($type == 'PremiunMember'): ?>
            <span class="badge badge-danger m-left-xs bounceIn animation-delay4 paid" id="paid" ><?php echo $type;?></span>
          <?php endif; ?>

            <?php if($type == 'Reseller'): ?>
            <span class="badge badge-danger m-left-xs bounceIn animation-delay4 reseller" id="reseller" ><?php echo $type;?></span>
          <?php endif; ?>

            <?php if($type == 'Donor'): ?>
            <span class="badge badge-danger m-left-xs bounceIn animation-delay4 donor" id="donor" ><?php echo $type;?></span>
          <?php endif; ?>

            <?php if($type == 'Tester'): ?>
            <span class="badge badge-danger m-left-xs bounceIn animation-delay4 donor" id="donor" ><?php echo $type;?></span>
          <?php endif; ?>

          </div>
              <div class="status">MandiokChk <br> </div>
              <div class="creditosmenu" ><?php echo $credits . ' Créditos' ?></div>
            </div>
          </div>

          <!-- <p class="menu-title sm">___________________</p> -->
          <ul>
            <li class="start  open active "> <a class="dashboard" href="<?php echo $_SERVER['DOCUMENT ROOT'].'/'; ?>"><i class="material-icons">home</i> <span class="title">Dashboard</span></a>
            </li>
            <li >
              <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/lives'; ?>" style="color: #D1DADE" class="lives"> <i class="fa fa-check fa-lg" style="color: #D1DADE"></i> <span class="title">Mis lives</span></a>
            </li>
            <li>
              <a href="javascript:;"> <i class="fa fa-code"></i> <span class="title">Herramientas</span> <span class=" arrow"></span> </a>
              <ul class="sub-menu">
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/ccgen/'; ?>">Generador de CC's</a> </li>
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/extrapolar/'; ?>">Extrapolador de CC's</a> </li>
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/correo/'; ?>">Correo Temporal</a> </li>
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/chkproxy/'; ?>">Checker de Proxys</a> </li>
              </ul>
            </li>
            <li>
              <a href="javascript:;"> <i class="fa fa-credit-card"></i> <span class="title">Gates   </span> <span class=" arrow"></span><span class="badge badge-alert bounceIn animation-delay5" style="color: black!important; background-color: #00FFFF!important;">1</span> </a>
              <ul class="sub-menu">
           <!--      <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/free/'; ?>">Free Users</a> </li> -->
                <!-- <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/senju/'; ?>">Senju Gate<span id="vip" class="badge badge-alert bounceIn animation-delay5" style="background-color: #F92447; color: whitesmoke;">OFF</span></a> </li> -->
                 <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/tau/'; ?>">Tau<span id="vip" class="badge badge-alert bounceIn animation-delay5" style="background-color: green; color: whitesmoke;">EXCLUSIVE</span></a> </li>
<!--                 <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/kerana/'; ?>">Kerana<span id="vip" class="badge badge-alert bounceIn animation-delay5" style="background-color: #119C2F; color: whitesmoke;">ON</span></a> </li>-->
<!--                 <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/pombero/'; ?>">Pombero<span id="vip" class="badge badge-alert bounceIn animation-delay5" style="background-color: #119C2F; color: whitesmoke;">ON</span></a> </li>-->
<!--                 <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/kurupi/'; ?>">Kurupi<span id="vip" class="badge badge-alert bounceIn animation-delay5" style="background-color: #119C2F; color: whitesmoke;">ON</span></a> </li> -->
<!--                 <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/luison/'; ?>">Luison<span id="vip" class="badge badge-alert bounceIn animation-delay5" style="background-color: #119C2F; color: whitesmoke;">ON</span></a> </li>-->
<!--                 <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/nara/'; ?>">Nara Gate<span id="vip" class="badge badge-alert bounceIn animation-delay5" style="background-color: #171717; color: #c40303;">NEW</span></a> </li> -->
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/pilsen/'; ?>">Pilsen<span id="vip" class="badge badge-alert bounceIn animation-delay5">API DIE</span></a> </li>
              </ul>
            </li>
<!--             <li>
              <a href="javascript:;"> <i class="fa fa-bookmark fa-lg"></i> <span class="title">Account Checker</span> <span class=" arrow"></span></a>
              <ul class="sub-menu">
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/netflix/'; ?>">Netflix</a> </li>
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/walmart/'; ?>">Walmart</a> </li>              
              </ul>
            </li> -->
            <?php if($admin==1){ ?>  
            <li>
              <a href="javascript:;"> <i class="fa fa-credit-card"></i> <span class="title">Gates Vip</span> <span class=" arrow"></span> </a>
              <ul class="sub-menu">
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/tauhakerana/'; ?>">TAUHAKERANA<span id="vip" class="badge badge-alert bounceIn animation-delay5" style="background-color: transparent; color: whitesmoke;">VIP</span></a> </li>
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/netflix/'; ?>">NETFLIX<span id="vip" class="badge badge-alert bounceIn animation-delay5" style="background-color: transparent; color: whitesmoke;">VIP</span></a> </li>
              </ul>
            </li>
            <?php } ?>
            <li>
              <a href="javascript:;"> <i class="fa fa-gift fa-lg"></i> <span class="title">Canjear Códigos</span> <span class=" arrow"></span> </a>
              <ul class="sub-menu">
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/buy/'; ?>">Créditos</a> </li>
              </ul>
            </li>
            <?php if($admin==1){ ?>  
            <li>
              <a href="javascript:;"> <i class="fa fa-key fa-lg"></i> <span class="title">Keys</span> <span class=" arrow"></span> </a>
              <ul class="sub-menu">
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/keyvip/'; ?>">Keys (Paid)</a> </li>
                <li> <a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/keyfree/'; ?>">Keys (Free)</a> </li>
                <li><a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/keycreditos/'; ?>">Keys (Creditos)</a></li>
                <li><a href="<?php echo $_SERVER['DOCUMENT ROOT'].'/keytest/'; ?>">Keys (Testers)</a></li>
              </ul>
            </li>
            <?php } ?>
             
           <!--  <li class="start"> <a href="banned"><i class="fa fa-ban fa-lg"></i> <span class="title">Usuarios Baneados</span> <span class="badge badge-danger bounceIn animation-delay5"><?php echo $banned;?></span></a> -->
            </li>
          </ul>

        <div style="
        /*position: relative;*/
        /*color: red!important;*/
        text-align: center;
        font-size: 12px;
        margin-top: 10px;
        border-top: 1px solid #8B91A0;
        padding-top: 30px;


        ">
        <div >
          
          
        </div>

        <a style="border: 2px solid #8B91A0; border-radius: 5px; padding: 3px 6px 3px 6px; color:whitesmoke!important; " href="https://t.me/mandiokdev" target="_blank">Soporte vía Telegram</a>

        </div>
        </div>
      </div>