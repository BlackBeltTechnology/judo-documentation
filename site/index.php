<!doctype html>
<?php
require 'vendor/autoload.php';

session_start();

include 'provider.php';

// If access_token set in the session, we get it.
if (isset($_SESSION['access_token'])) {
	$token = $_SESSION['access_token'];
	
	if ($token->hasExpired()) {
		try {
			$newAccessToken = $provider->getAccessToken('refresh_token', [
				'refresh_token' => $token->getRefreshToken()
			]);
			$_SESSION['access_token'] = $newAccessToken;
		} catch (Exception $e) {
			unset($_SESSION['oauth2state']);
			unset($_SESSION['access_token']);
			$authUrl = $provider->getAuthorizationUrl();
			$_SESSION['oauth2state'] = $provider->getState();
			header('Location: '.$authUrl);
			// exit('Failed to get refresh token: '.$e->getMessage());
		} 
	}
}

// Check the toke is in the session or not
// There is no session token, get one
if (!isset($_SESSION['access_token'])) {

    // If URL has code prameter it means 
	if (!isset($_GET['code'])) {
		// If we don't have an authorization code then get one
		$authUrl = $provider->getAuthorizationUrl();
		$_SESSION['oauth2state'] = $provider->getState();
		header('Location: '.$authUrl);
		exit;
	// Check given state against previously stored one to mitigate CSRF attack
	} elseif (empty($_GET['state']) || ($_GET['state'] !== $_SESSION['oauth2state'])) {
		unset($_SESSION['oauth2state']);
		exit('Invalid state, make sure HTTP sessions are enabled.');
	} else {
		// Try to get an access token (using the authorization coe grant)
		try {
			$token = $provider->getAccessToken('authorization_code', [
				'code' => $_GET['code']
			]);
		} catch (Exception $e) {
			exit('Failed to get access token: '.$e->getMessage());
		}
		try {
			// We got an access token, let's now get the user's details
			$user = $provider->getResourceOwner($token);
			$_SESSION['user'] = $user;                                                 

		} catch (Exception $e) {
			exit('Failed to get resource owner: '.$e->getMessage());
		} 
		// Store token to session        
		 $_SESSION['access_token'] = $token;                                                 
		 header('Location: https://download.judo.codes/');
		 exit;
	}
}

// Prepare user data
if (isset($_SESSION['user'])) {
	$user = $_SESSION['user'];
}

?>
<html data-wf-domain="www.judo.codes" data-wf-page="5e68ca72e3a01a736b79102a" data-wf-site="5bf57043705ca1791ce2ac4c" class="w-mod-js w-mod-ix wf-sourcesanspro-n4-active wf-sourcesanspro-n2-active wf-sourcesanspro-n9-active wf-sourcesanspro-n3-active wf-sourcesanspro-i2-active wf-sourcesanspro-i3-active wf-active" data-whatinput="mouse" data-whatintent="mouse">
<head>
	<meta charset="utf-8"> 
	<title>Download - JUDO Java Low-code Platform</title>
	<meta content="JUDO is a new generation low-code platform for desktop, cloud, and mobile Java projects. It is optimized for creating and operating enterprise automation applications agilely." name="description"> 
	<meta content="Homepage - JUDO Java Low-code Platform" property="og:title"> 
	<meta content="JUDO is a new generation low-code platform for desktop, cloud, and mobile Java projects. It is optimized for creating and operating enterprise automation applications agilely." property="og:description"> 
	<meta content="summary" name="twitter:card"> 
	<meta content="width=device-width, initial-scale=1" name="viewport"> 
<!--	<link href="https://assets.website-files.com/5bf57043705ca1791ce2ac4c/css/judo-blackbelt.762b8adf1.min.css" rel="stylesheet" type="text/css"> -->
<!--	<link href="https://assets.website-files.com/5bf57043705ca1791ce2ac4c/css/judo-blackbelt.762b8adf1.min.css" rel="stylesheet" type="text/css"> -->
	<link href="https://assets.website-files.com/5bf57043705ca1791ce2ac4c/css/judo-blackbelt.09df83c94.min.css" rel="stylesheet" type="text/css">
	<!-- <link href="https://assets.website-files.com/5bf57043705ca1791ce2ac4c/css/judo-blackbelt.995ce4d03.min.css" rel="stylesheet" type="text/css"> -->
<!--	<script type="text/javascript" async="" src="https://cdn.mxpnl.com/libs/mixpanel-2-latest.min.js">
	</script> -->
	<script type="text/javascript" async="" src="https://cdn.segment.com/analytics.js/v1/LM9xldkrKE1QZjuX2eUMp9Jm4SW3yuxr/analytics.min.js">
	<script type="text/javascript" async="" src="detectos.js">

	</script>
	<script src="//js.hs-analytics.net/analytics/1583860200000/5025443.js" type="text/javascript" id="hs-analytics">
	</script>
	<script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript">
	</script>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:200,200italic,300,300italic,regular,900&amp;subset=latin,latin-ext" media="all"> 
	<link rel="stylesheet" href="judo.css" type="text/css"> 
	<script type="text/javascript">

        WebFont.load({
            google: {
                families: ["Source Sans Pro:200,200italic,300,300italic,regular,900:latin,latin-ext"]
            }
        });
    
	</script>
<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js" type="text/javascript"></script><![endif]-->
	<script type="text/javascript">

        ! function(o, c) {
            var n = c.documentElement,
                t = " w-mod-";
            n.className += t + "js", ("ontouchstart" in o || o.DocumentTouch && c instanceof DocumentTouch) && (n.className += t + "touch")
        }(window, document);
    
	</script>
	<link href="judo-ico-s.png" rel="shortcut icon" type="image/x-icon"> 
	<link href="judo-ico-m.png" rel="apple-touch-icon"> <style type="text/css">
        @import url(inter.s3.3a4044b2f3.css);
    </style>
	<style data-emotion=""></style>
	<!-- #ffa790 -->
	<style>
    	.section.full-screen.background-image-side.home {
	   		 background-image: url(launch-rocket.png),-webkit-gradient(linear,left top,left bottom,color-stop(22%,#fff),color-stop(99%,rgba(160,219,224,.52)));
		    background-image: url(launch-rocket.png),linear-gradient(180deg,#fff 22%,#ffd3c8 99%);
		}
		
		.install-button {
			background-color: #bdbdbd;
			position: static;
			padding: 0px 4px 0px 4px;
			border: 1px solid #3d3d3d;
			border-radius: 4px;
			box-shadow: 0 2px 2px 0 rgba(1,58,117,.33);
		}
		.list-item {
			font-size: 18px;
			font-family: 'Source Sans Pro',sans-serif;
		}
		pre {
			font-size: 0.8em;
		}
		
		.dropbtn {
			background: transparent;
			color: white;
			padding: 16px;
			font-size: 16px;
			border: none;
		}

		.dropdown {
			position: relative;
			display: inline-block;
			background: transparent;
		}

		.dropdown-content {
			text-align: center;
			display: none;
			position: absolute;
			background-color: #f1f1f1;
			border-radius: 10px;
			min-width: 200px;
			box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
			z-index: 1;
		}

		.dropdown-content div {
			color: black;
			padding: 12px 16px;
			text-decoration: none;
			display: block;
		}

		.dropdown-content a:hover {background-color: #ddd;}

/*		.dropdown:hover .dropdown-content {display: block;} */

		.show {display:block;}
    </style>
    
    <script type="text/javascript">

    	/* When the user clicks on the button,
		toggle between hiding and showing the dropdown content */
		function myUserClick() {
  			document.getElementById("myUser").classList.toggle("show");
		}

		// Close the dropdown menu if the user clicks outside of it
		window.onclick = function(event) {
			if (!event.target.matches('.dropbtn')) {
				var dropdowns = document.getElementsByClassName("dropdown-content");
				var i;
				for (i = 0; i < dropdowns.length; i++) {
					var openDropdown = dropdowns[i];
					if (openDropdown.classList.contains('show')) {
						openDropdown.classList.remove('show');
					}
				}
			}
		}
	</script>

	<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
</head>
<?php
	$currentPage = "download";
//	$ariaDownload = "aria-current=\"page\"";
	
	if (isset($_GET['page'])) {
		if ($_GET['page'] == "documentation") {
			$currentPage = "documentation";
		}
	}
?>
<body>
<div style="opacity: 1;" class="page-wrapper">
	<div data-collapse="medium" data-animation="default" data-duration="400" class="nav-bar w-nav">
		<div class="wrapper navbar-2 w-container">
			<div class="div-block-8">
				<a href="/" aria-current="page" class="nav-logo-2 w-inline-block"><img src="https://assets.website-files.com/5bf57043705ca1791ce2ac4c/5c4e0ad6a29a8fdd5eefedf6_judo-color-logo.svg" width="74" alt="" class="image-10"></a> 
			</div>
			<nav role="navigation" class="nav-menu-2 w-nav-menu">
				<a href="/?page=download" <?php if ($currentPage == "download") { echo "aria-current=\"page\""; } ?> class="nav-link-2 w-nav-link" style="max-width: 1230px;">Download</a>
				<a href="/?page=documentation" <?php if ($currentPage == "documentation") { echo "aria-current=\"page\""; } ?>class="nav-link-2 w-nav-link" style="max-width: 1230px;">Documentation</a>
				<a href="https://issues.judo.technology/projects/judo?jump=welcome" class="nav-link-2 w-nav-link" style="max-width: 1230px;" target="_blank">Issues</a> 
				<a href="https://riot.judo.technology/index.html#/login" class="nav-link-2 w-nav-link" style="max-width: 1230px;" target="_blank">Chat</a> 
				<a href="https://judo.codes/" aria-current="page" class="nav-link-2 w-nav-link w" style="max-width: 1230px;">Back to Main Site</a>
			</nav>
			
			<div class="dropdown">
  				<button onclick="myUserClick()" class="dropbtn" style="width: 32px; height: 32px;background-image: url('account.svg'); background-size: cover;"></button>
				<div id="myUser" class="dropdown-content" style="right: 0">
					<div><?php printf('Welcome <b>%s!</b>', $user->getName()); ?></div>
					<div class="nav-cta-button-container"><a href="/logout" class="nav-link-2 border w-nav-link" style="max-width: 1230px;">Logout</a></div>
				</div>
			</div>

			<div class="menu-button-2 w-nav-button">
				<div class="burger-icon w-icon-nav-menu">
				</div>
			</div>
		</div>
		<div class="w-nav-overlay" data-wf-ignore="">
		</div>
	</div>


<?php if($currentPage == 'download') : ?>
	<div class="section full-screen background-image-side home">
		<div class="wrapper">
			<div class="row">
				<div class="col lg-6 md-3 sm-2 hero-text-section">
					<div class="value-proposition-container">
						<h1 class="heading">
							<strong class="bold-text">This is our download area</strong><br>
						</h1>
						<p class="short-paragraph">
							You can download JUDO product to your platform. Windows, MacOS and Linux are supported.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="section foreword">
		<div class="wrapper prologue download">
			<h1 class="heading-2 download">
				Download JUDO Designer latest beta
			</h1>
			<div class="row">
				<div class="col lg-4">
					<div data-w-id="3fcc87c3-b444-e5df-b5e3-2bd98c30e988" style="opacity: 1; transform: translate3d(0px, 0px, 0px) scale3d(1, 1, 1) rotateX(0deg) rotateY(0deg) rotateZ(0deg) skew(0deg, 0deg); transform-style: preserve-3d;" class="margin-bottom">
						<img src="windows.svg" width="128" alt="" class="column-image" style="align-self: center">
						<h4 class="heading-21" style="align-self: center">
							Windows
						</h4>
					</div>
					<div class="button-holder-2">
						<a href="https://download.judo.codes/designer/1.0-beta1/judo-designer_1.0-beta1-win32.win32.x86_64.exe" class="button feature w-button">Windows Installer</a>
					</div>
					<div class="button-holder-2">
						<a href="https://download.judo.codes/designer/1.0-beta1/judo-designer_1.0-beta1-win32.win32.x86_64.zip" class="button feature w-button">Windows ZIP<br></a>
					</div>
				</div>
				<div class="col lg-4">
					<div data-w-id="3fcc87c3-b444-e5df-b5e3-2bd98c30e98f" style="opacity: 1; transform: translate3d(0px, 0px, 0px) scale3d(1, 1, 1) rotateX(0deg) rotateY(0deg) rotateZ(0deg) skew(0deg, 0deg); transform-style: preserve-3d;" class="margin-bottom">
						<img src="apple-logo.svg" width="128" alt="" class="column-image" style="align-self: center">
						<h4 class="heading-21" style="align-self: center">
							Mac
						</h4>
					</div>
					<div class="button-holder-2">
						<a href="#" class="button feature w-button">Installer coming soon</a>
					</div>
					<div class="button-holder-2">
						<a href="https://download.judo.codes/designer/1.0-beta1/judo-designer_1.0-beta1-macosx.cocoa.x86_64.tar.gz" class="button feature w-button">MacOS tar.gz</a>
					</div>
				</div>
				<div class="col lg-4">
					<div data-w-id="3fcc87c3-b444-e5df-b5e3-2bd98c30e996" style="opacity: 1; transform: translate3d(0px, 0px, 0px) scale3d(1, 1, 1) rotateX(0deg) rotateY(0deg) rotateZ(0deg) skew(0deg, 0deg); transform-style: preserve-3d;" class="margin-bottom">
						<img src="linux.svg" width="128" alt="" class="column-image" style="align-self: center">
						<h4 class="heading-21" style="align-self: center">
							Linux
						</h4>
					</div>
					<div class="button-holder-2">
						<a href="https://download.judo.codes/designer/1.0-beta1/judo-designer_1.0-beta1-linux.gtk.x86_64_all.deb" class="button feature w-button">Linux Debian Installer</a>
					</div>
					<div class="button-holder-2">
						<a href="https://download.judo.codes/designer/1.0-beta1/judo-designer_1.0-beta1-linux.gtk.x86_64.tar.gz" class="button feature w-button">Linux tar.gz</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="section margin-bottom-2">
		<div class="wrapper download">
			<h1 class="heading-2">Installation instruction<br></h1>
			<div data-duration-in="300" data-duration-out="100" class="w-tabs">
				<div class="tabs-menu-2 w-tab-menu">
					<a data-w-tab="Tab 1" class="tab-link w-inline-block w-tab-link w--current" style="width: 33%">
						<div class="text-block-8">Windows</div>
					</a>
					<a data-w-tab="Tab 2" class="tab-link w-inline-block w-tab-link" style="width: 33%">
						<div class="text-block-8">MacOS</div>
					</a>
					<a data-w-tab="Tab 3" class="tab-link w-inline-block w-tab-link" style="width: 33%">
						<div class="text-block-8">Linux</div>
					</a>
				</div>
				<div class="w-tab-content">
					<div data-w-tab="Tab 1" class="w-tab-pane w--tab-active">
						<div class="row sm-reverse">
							<div class="col lg-4 sm-2 lg-vertical-align home">
								<div class="sm-align-centre">
									<h2 class="heading-3">Windows</h2>
									<p class="margin-bottom">We recommend to prefer the self-extracting distribution for your operating system. Self-extracting distributions guide you through the installation process.<br></p>
								</div>
							</div>
							<div class="col lg-4 sm-2 lg-vertical-align home">
								<img src="windows.svg" width="625" alt="" class="side-image">
							</div>
						</div>
						<div class="row sm-reverse">
							<div class="col lg-4 sm-2 lg-vertical-align home">
								<div class="sm-align-centre">
									<p class="paragraph-2"><strong>To install JUDO Designer on Windows using Self-extracting distribution:</strong><br></p>
									<ol class="list">
										<li class="list-item">Run the downloaded executable.</li>
										<li class="list-item">If an earlier version of JUDO Designer is installed on your computer, manually delete the folder where it is installed or run the <b>uninstall.exe</b><br></li>
										<li class="list-item">Windows Defender may warn you that an unrecognized app will start. Our distribution package does not put your PC at risk. To continue the installation select the Run anyway option.<br></li>
										<li class="list-item">The installer asks for the destination folder. Use <code>judo-designer</code> within your home directory, if it is not set. Click on the <b class="install-button">Install</b> button.<br></li>
										<li class="list-item">The installation takes a couple of seconds. Once the installation completed click <b class="install-button">Close</b> button and the installation dialog disappears.<br></li>
										<li class="list-item">Find and run JUDO Designer in Windows Start menu.<br></li>
										<li class="list-item">JUDO Designer asks for the workspace. If the predefined workspace folder is OK, click <b class="install-button">Launch</b> button.<br></li>
									</ol>
									<p class="paragraph-2">When you start your modeled application on Windows, you may see the following error message in the Console view:</p>	
									<pre>org.osgi.framework.BundleException: </pre><pre>Unable to resolve hu.blackbelt.judo.application-listener</pre>
									<p class="paragraph-2">The error does not affect the operation of the application.</p>
								</div>
							</div>

							<div class="col lg-4 sm-2 lg-vertical-align home">
								<div>
									<p class="paragraph-2"><strong>To install JUDO Designer on Windows using ZIP Distribution:</strong><br></p>
									<p>The ZIP distributions are recommended if you have limited permission on your operating system.<br></p>
									<ol>
										<li class="list-item">Unpack the distribution into an empty directory<br></li>
										<li class="list-item">Run the judo-designer executable<br></li>
										<li class="list-item">JUDO Designer asks for the workspace. If the predefined workspace folder is OK, click <b class="install-button">Launch</b> button.<br></li>
									</ol>
									<p class="paragraph-2">When you start your modeled application on Windows, you may see the following error message in the Console view:</p>	
									<pre>org.osgi.framework.BundleException: </pre><pre>Unable to resolve hu.blackbelt.judo.application-listener</pre>
									<p class="paragraph-2">The error does not affect the operation of the application.</p>
								</div>
							</div>
						</div>
					</div>
					<div data-w-tab="Tab 2" class="w-tab-pane">
						<div class="wrapper">
							<div class="row">
								<div class="col lg-4 sm-2 lg-vertical-align home">
									<div class="sm-align-centre">
										<h2 class="heading-4">MacOS</h2>
										<p> We does not have self-extracting installer currently for MacOS. It will be available soon.<br></p>
										<div class="div-block-72">
											<p class="paragraph-2"><strong>To install JUDO Designer on MacOS using tar.gz distribution:</strong><br></p>
											<ol class="list-4">
												<li class="list-item">Unpack the given tar.gz. with unarchiver or Keka<br><br>Because MacOS have some security role which prevent to install the the uncompressed application from user’s home directory, it’s recommended to move the downloaded tar.gz to /tmp directory and follow the steps from there.<br><br></li>
												<li class="list-item">Move the application to /Applicartion folder<br><br>When the application is still unpacked inside home or download directory, the following message can be shown :<br></li>
											</ol>
											<img src="https://assets.website-files.com/5bf57043705ca1791ce2ac4c/5e68aed77c7882b6ca13e35e_mac-troubleshoot.png" alt="">
											<ol class="w-list-unstyled">
												<li class="list-item unordered">To repair it, open Terminal and execute the following commands:<br><br><pre>xattr -d com.apple.quarantine /Applications/JUDODesigner.app</pre></li>
											</ol>
										</div>
									</div>
								</div>
								<div class="col lg-6 home">
									<img src="apple-logo.svg" width="625" alt="" class="side-image logo">
								</div>
							</div>
						</div>
					</div>
					<div data-w-tab="Tab 3" class="w-tab-pane">
						<div class="row sm-reverse">
							<div class="col lg-4 sm-2 lg-vertical-align home">
								<div class="sm-align-centre">
									<h2 class="heading-3">Linux</h2>
									<p class="margin-bottom">We recommend to prefer the self-extracting distribution for your operating system. Self-extracting distributions guide you through the installation process.<br></p>
								</div>
							</div>
							<div class="col lg-4 sm-2 lg-vertical-align home">
								<img src="linux.svg" width="625" alt="" class="side-image">
							</div>
						</div>

						<div class="row sm-reverse">
							<div class="col lg-4 sm-2 lg-vertical-align home">
								<div class="sm-align-centre">
									<p class="paragraph-2"><strong>To install JUDO Designer on Debian/Ubuntu using DEB distribution:</strong><br></p>
									<p>Most of the time the Ubuntu/Debian installs graphical package manager, so double click on the package opens a package manager where the installation is guided.It can be installed via terminal too:</p>
									<ol class="list-2">
										<li class="list-item">Open a terminal and type:<br><pre>sudo dpkg -i judo-designer_latest-linux.gtk.x86_64_all.deb</pre></li>
										<li class="list-item">To start launch JUDO Designer can use the desktop launcher or type the following command:<br><pre>/usr/lib/judo-designer/judo-designer</pre>You can also find the <b>JUDO Designer</b> launch icon in the Start menu.<br></li>
										<li class="list-item">JUDO Designer asks for the workspace. If the predefined workspace folder is OK, click <b class="install-button">Launch</b> button.<br></li>
									</ol>
								</div>
							</div>
							<div class="col lg-4 sm-2 lg-vertical-align home">
								<div>
									<p class="paragraph-2"><strong>To install JUDO Designer on any Linux using tar.gz distribution:</strong><br></p>
									<p>The tar.gz distributions are recommended if you have limited permission on your operating system or does not have DEB package manager<br></p>
									<ol class="list-3">
										<li class="list-item">Unpack the distribution into an empty directory<br></li>
										<li class="list-item">Open a terminal and type where the application is unpacked<br><pre>./add-menuitem.sh</pre></li>
										<li class="list-item">To start launch <b>JUDO Designer</b> can use the desktop launcher or type the following command on the unpack folder:<br><pre>./judo-designer</pre></li>
										<li class="list-item">JUDO Designer asks for the workspace. If the predefined workspace folder is OK, click <b class="install-button">Launch</b> button.<br></li>
									</ol>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>


	<div class="section foreword">
		<div class="wrapper prologue">
			<div class="col lg-4 sm-2 lg-vertical-align home">
				<div class="sm-align-centre">
					<h1 class="heading-2">Download documentation for JUDO Designer latest beta<br></h1>
						<div class="row pdf">
							<div class="col" style="align-items: center; width: 100%"> 
								<img class="column-image" width="248px" src="documentation.svg" title="Go to documentation" alt="Go to documentation">
								<div style="" class="button-holder-1">
									<a class="button w-button feature" style="" href="https://download.judo.codes/?page=documentation">Go to documentation</a>
								</div> 
							</div>
						</div>
				</div>
			</div>
		</div>
	</div>


<?php endif; ?>


<?php if($currentPage == 'documentation') : ?>
	<div class="section full-screen background-image-side home">
		<div class="wrapper">
			<div class="row">
				<div class="col lg-6 md-3 sm-2 hero-text-section">
					<div class="value-proposition-container">
						<h1 class="heading">
							<strong class="bold-text">This is our documentation download area</strong><br>
						</h1>
						<p class="short-paragraph">
							Welcome to the JUDO documentation!<br />
							The purpose of this short how-to is to help you navigate through JUDO documents.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="section foreword">
		<div class="wrapper prologue">
			<div class="col lg-4 sm-2 lg-vertical-align home">
				<div class="sm-align-centre">
					<h2 class="heading-2">
						How to read JUDO documentation
					</h2>
					<p class="margin-bottom">
						JUDO documentation has been prepared for beginners to learn the business goals, the basic concepts and features of JUDO Designer. Once you have read the documentation and completed the tutorial, you will have the experience to start modeling your own application domains. 
					</p>
					<p class="margin-bottom">
						No specific skill is required as a prerequisite to understand the learning material of the JUDO documents. However, understanding object-oriented concepts and having at least some basic programming practice greatly helps you gain knowledge about application modeling. 
					</p>
					<p class="margin-bottom">
						For a solid understanding, we recommend that you read the documentation in the following order. 
					</p>
				</div>
			</div>
		</div>
	</div>
	<div class="section">
		<div class="wrapper">
			<div class="row">
				<div class="col lg-6 home">
					<img src="introduction.svg" width="625" data-w-id="c2117430-ddcb-03d8-45a0-25c10c4ac29c" style="opacity: 0;" alt="" class="side-image">
				</div>
				<div class="col lg-4 sm-2 lg-vertical-align home">
					<div class="sm-align-centre">
						<h2 class="heading-2">
							JUDO Introduction
						</h2>
						<p class="margin-bottom">
							This document will help you to understand JUDO&#8217;s motivation. 
						</p>
					</div>
					<div class="wrapper prologue">
						<div class="row">
							<div class="col" style="align-items: center; width: 50%"> 
								<img class="column-image" src="pdf.svg" style="width:80px; height:80px;" title="Download PDF" alt="Download PDF">
								<div style="" class="button-holder-1">
									<a class="button w-button feature" style="" href="https://download.judo.codes/documentation/1.0-beta1/intro/introduction.pdf">Download PDF</a>
								</div> 
							</div>
							<div class="col" style="align-items: center; width: 50%"> 
								<img class="column-image" src="html.svg" style="width:80px; height:80px;" title="Browse HTML" alt="Browse HTML">
								<div style="" class="button-holder-1">
									<a class="button w-button feature" style="" href="https://download.judo.codes/documentation/1.0-beta1/intro/introduction.html">Browse HTML</a> 
								</div>
							</div> 
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="section">
		<div class="wrapper">
			<div class="row sm-reverse">
				<div class="col lg-4 sm-2 lg-vertical-align home">
					<div class="sm-align-centre">
						<h2 class="heading-2">
							<a href="https://judo.codes/judo-download">Download</a> and install JUDO Designer.
						</h2>
						<p class="margin-bottom">
							Once you have downloaded your distribution follow the appropriate installation instructions below. 							
						</p>
					</div>
					<div class="wrapper prologue">
						<div class="row">
							<div class="col" style="align-items: center; width: 50%"> 
								<img class="column-image" src="pdf.svg" style="width:80px; height:80px;" title="Download PDF" alt="Download PDF">
								<div style="" class="button-holder-1">
									<a class="button w-button feature" style="" href="https://download.judo.codes/documentation/1.0-beta1/install/installation_guide.pdf">Download PDF</a>
								</div> 
							</div>
							<div class="col" style="align-items: center; width: 50%"> 
								<img class="column-image" src="html.svg" style="width:80px; height:80px;" title="Browse HTML" alt="Browse HTML">
								<div style="" class="button-holder-1">
									<a class="button w-button feature" style="" href="https://download.judo.codes/documentation/1.0-beta1/install/installation_guide.html">Browse HTML</a> 
								</div>
							</div> 
						</div>
					</div>
				</div>
				<div class="col lg-6 home">
					<img src="cloud-computing.svg" width="625" data-w-id="c45d42da-8073-d575-ca74-d4058a01b4ff" style="opacity: 0;" alt="" class="side-image">
				</div>
			</div>
		</div>
	</div>
	<div class="section">
		<div class="wrapper">
			<div class="row">
				<div class="col lg-6 home">
					<img src="tutorial.svg" width="625" data-w-id="05e26796-7953-ee83-8978-6eb4fe1c8dc0" style="opacity: 0;" alt="" class="side-image">
				</div>
				<div class="col lg-4 sm-2 lg-vertical-align home">
					<div class="sm-align-centre">
						<h2 class="heading-2">
							Tutorials
						</h2>
						<p class="margin-bottom">
							Complete the JUDO Tutorials to get hands-on experience.
						</p>
					</div>
					<div class="wrapper prologue">
						<div class="row">
							<div class="col" style="align-items: center; width: 50%"> 
								<img class="column-image" src="pdf.svg" style="width:80px; height:80px;" title="Download PDF" alt="Download PDF">
								<div style="" class="button-holder-1">
									<a class="button w-button feature" style="" href="https://download.judo.codes/documentation/1.0-beta1/tutorial/tutorial.pdf">Download PDF</a>
								</div> 
							</div>
							<div class="col" style="align-items: center; width: 50%"> 
								<img class="column-image" src="html.svg" style="width:80px; height:80px;" title="Browse HTML" alt="Browse HTML">
								<div style="" class="button-holder-1">
									<a class="button w-button feature" style="" href="https://download.judo.codes/documentation/1.0-beta1/tutorial/tutorial.html">Browse HTML</a> 
								</div>
							</div> 
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="section">
		<div class="wrapper">
			<div class="row sm-reverse">
				<div class="col lg-4 sm-2 lg-vertical-align home">
					<div class="sm-align-centre">
						<h2 class="heading-2">
							JUDO User Guide
						</h2>
						<p class="margin-bottom">
							Finally, refer to the JUDO User Guide for important concepts and detailed knowledge. 
						</p>
					</div>
					<div class="wrapper prologue">
						<div class="row">
							<div class="col" style="align-items: center; width: 50%"> 
								<img class="column-image" src="pdf.svg" style="width:80px; height:80px;" title="Download PDF" alt="Download PDF">
								<div style="" class="button-holder-1">
									<a class="button w-button feature" style="" href="https://download.judo.codes/documentation/1.0-beta1/user/user_guide.pdf">Download PDF</a>
								</div> 
							</div>
							<div class="col" style="align-items: center; width: 50%"> 
								<img class="column-image" src="html.svg" style="width:80px; height:80px;" title="Browse HTML" alt="Browse HTML">
								<div style="" class="button-holder-1">
									<a class="button w-button feature" style="" href="https://download.judo.codes/documentation/1.0-beta1/user/user_guide.html">Browse HTML</a> 
								</div>
							</div> 
						</div>
					</div>
				</div>
				<div class="col lg-6 home">
					<img src="user-guide.svg" width="625" data-w-id="70ae44ad-5e7a-77cd-2685-4727cb83cf31" style="opacity: 0;" alt="" class="side-image">
				</div>
			</div>
		</div>
	</div>
	<div class="section">
		<div class="wrapper">
			<div class="row">
				<div class="col lg-6 home">
					<img src="bug.svg" width="625" data-w-id="c2117430-ddcb-03d8-45a0-25c10c4ac29c" style="opacity: 1; transform: translate3d(0px, 0px, 0px) scale3d(1, 1, 1) rotateX(0deg) rotateY(0deg) rotateZ(0deg) skew(0deg, 0deg); transform-style: preserve-3d;" alt="" class="side-image">
				</div>
				<div class="col lg-4 sm-2 lg-vertical-align home">
					<div class="sm-align-centre">
						<h2 class="heading-2">
							Known Issues
						</h2>
						<p class="margin-bottom">
							We're always working to resolve problems related to JUDO. 
						</p>
					</div>
					<div class="wrapper prologue">
						<div class="row">
							<div class="col" style="align-items: center; width: 100%"> 
								<img class="column-image" src="issuetracker.svg" style="width:80px; height:80px;" title="Go to issue tracker" alt="Go to issue tracker">
								<div style="" class="button-holder-1">
									<a class="button w-button feature" style="" href="https://issues.judo.technology/projects/judo" target="_blank">Go to issue tracker</a>
								</div> 
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="section">
		<div class="wrapper">
			<div class="row sm-reverse">
				<div class="col lg-4 sm-2 lg-vertical-align home">
					<div class="sm-align-centre">
						<h2 class="heading-2">
							Chat
						</h2>
						<p class="margin-bottom">
							With our online support, you can chat with us, send and receive screenshots, and effectively fix problems.  
						</p>
					</div>
					<div class="wrapper prologue">
						<div class="row">
							<div class="col" style="align-items: center; width: 100%"> 
								<img class="column-image" src="riot.svg" style="width:80px; height:80px;" title="Chat" alt="Chat">
								<div style="" class="button-holder-1">
									<a class="button w-button feature" style="" href="https://riot.judo.technology/index.html#/login" target="_blank">Let's talk</a> 
								</div>
							</div> 
						</div>
					</div>
				</div>
				<div class="col lg-6 home">
					<img src="group.svg" width="625" data-w-id="70ae44ad-5e7a-77cd-2685-4727cb83cf31" style="opacity: 0;" alt="" class="side-image">
				</div>
			</div>
		</div>
	</div>
	
	<!-- Slack invite -->
	<div class="section foreword">
		<div class="wrapper prologue">
			<div class="col lg-4 sm-2 lg-vertical-align home">
				<div class="sm-align-centre">
					<h2 class="heading-2">
						We wish you a pleasant reading and learning!
					</h2>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>

	<div class="footer-blacked">
	   <div class="wrapper">
		  <div class="row">
			 <div class="col lg-3 md-4"><a href="#" data-ix="logo" class="footer-logo w-nav-brand"><img src="https://assets.website-files.com/5bf57043705ca1791ce2ac4c/5c4e0afd7c1ca4dc7705db92_judo-white-logo.svg" width="100" alt="" class="footer-logo-2"></a></div>
			 <div class="col lg-2 md-2 xs-1">
				<div class="footer-links-container">
				   <h5 class="footer-heading">Content</h5>
				   <a href="https://www.judo.codes/features" class="footer-link">Features</a><a href="https://www.judo.codes/about" class="footer-link">About</a><a href="https://www.blackbelt.hu/" target="_blank" class="footer-link">Corporate site</a>
				</div>
			 </div>
			 <div class="col lg-3 md-2 xs-1">
				<div class="footer-links-container">
				   <h5 class="footer-heading">Contact</h5>
				   <p class="footer-link">+36 1 611 0462</p>
				   <a href="mailto:info@judo.technology" class="w-inline-block">
					  <p class="footer-link">info@judo.technology</p>
				   </a>
				   <p class="footer-link">Canada Square<br>4 Kiralyfurdo street<br>H-1027 Budapest</p>
				</div>
			 </div>
			 <div class="col lg-4 md-2 sm-2">
				<h5 class="footer-heading">Newsletter</h5>
				<div class="form w-form">
				   <form id="email-form" name="email-form" data-name="Email Form" class="form-with-button horizontal"><input type="text" class="form-field no-bottom-margins inv w-input" maxlength="256" name="email-2" data-name="Email 2" placeholder="Email" id="email-2" required=""><input type="submit" value="Subscribe" data-wait="Please wait..." class="button form-button inv w-button"></form>
				   <div class="w-form-done">
					  <div>Thank you! Your submission has been received!</div>
				   </div>
				   <div class="w-form-fail">
					  <div>Oops! Something went wrong while submitting the form.</div>
				   </div>
				</div>
			 </div>
		  </div>
	   </div>
	   <div class="container-20 w-container">
		  <div class="w-layout-grid grid-6">
			 <div id="w-node-09a4f294bf44-c4aed9c6" class="text-block-14"><em class="italic-text">2020 BlackBelt Holding Zrt.</em></div>
			 <a href="https://www.judo.codes/impresszum" class="link-block-2 w-inline-block">
				<div class="footer-2-link"> Impressum</div>
			 </a>
			 <a id="w-node-09a4f294bf4a-c4aed9c6" href="https://www.judo.codes/privacy-policy" class="w-inline-block">
				<div class="footer-2-link"> Privacy Policy</div>
			 </a>
		  </div>
	   </div>
	</div>
</div>
<script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.4.1.min.220afd743d.js" type="text/javascript" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>
<script src="https://assets.website-files.com/5bf57043705ca1791ce2ac4c/js/judo-blackbelt.9b6cf7c5c.js" type="text/javascript"></script>
<!-- Start of HubSpot Embed Code -->
<script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/5025443.js"></script>
<!-- End of HubSpot Embed Code -->
</body>
</html>
