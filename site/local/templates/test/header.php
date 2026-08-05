<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
IncludeTemplateLangFile($_SERVER["DOCUMENT_ROOT"]."/bitrix/templates/".SITE_TEMPLATE_ID."/header.php");
CJSCore::Init(array("fx"));

use Bitrix\Main\Page\Asset;

Asset::getInstance()->addCss( SITE_TEMPLATE_PATH . '/assets/css/main.css');


$curPage = $APPLICATION->GetCurPage(true);

?><!DOCTYPE html>
<html xml:lang="<?=LANGUAGE_ID?>" lang="<?=LANGUAGE_ID?>">
<head>
	<title><?$APPLICATION->ShowTitle()?></title>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="user-scalable=no, initial-scale=1.0, maximum-scale=1.0, width=device-width">
	<link rel="shortcut icon" type="image/x-icon" href="<?=SITE_DIR?>favicon.ico" />
	<? $APPLICATION->ShowHead(); ?>
</head>
<body class="bx-background-image" <?$APPLICATION->ShowProperty("backgroundImage");?>>
<div id="panel"><? $APPLICATION->ShowPanel(); ?></div>
<div class="bx-wrapper" id="bx_eshop_wrap">
	<header class="bx-header">
		<div class="bx-header-section container">
			<!--region bx-header-->
			<div class="header-wrapper">
				<div class="header-logo">
					<a class="header__logo" href="<?=SITE_DIR?>">
						<?$APPLICATION->IncludeComponent(
							"bitrix:main.include",
							"",
							array(
								"AREA_FILE_SHOW" => "file",
								"PATH" => SITE_DIR."include/company_logo.php"),
							false
						);?>
					</a>
				</div>
				<div class="header-menu">
					<?php $APPLICATION->IncludeComponent(
						"bitrix:menu",
						"",
						array(
							"ROOT_MENU_TYPE" => "top",
							"MENU_CACHE_TYPE" => "A",
							"MENU_CACHE_TIME" => "36000000",
							"MENU_CACHE_USE_GROUPS" => "Y",
							"MENU_THEME" => "site",
							"CACHE_SELECTED_ITEMS" => "N",
							"MENU_CACHE_GET_VARS" => array(),
							"MAX_LEVEL" => "1",
							"CHILD_MENU_TYPE" => "left",
							"USE_EXT" => "Y",
							"DELAY" => "N",
							"ALLOW_MULTI_SELECT" => "N",
						),
						false
					);?>
				</div>
				<div class="header-basket">
					<a href="/personal/cart/">
						<img src="<?php echo SITE_TEMPLATE_PATH;?>/assets/icons/shopping-cart-simple.svg" alt="Корзина" />
					</a>
				</div>
			</div>	
			</div>
			

			<!--region breadcrumb-->
			<?if ($curPage != SITE_DIR."index.php"):?>
				<!-- <div class="row mb-4"> -->
				<div class="container" id="navigation">
					<!-- <div class="col" id="navigation"> -->
						<?php $APPLICATION->IncludeComponent(
							"bitrix:breadcrumb",
							"",
							array(
								"START_FROM" => "0",
								"PATH" => "",
								"SITE_ID" => "-"
							),
							false,
							Array('HIDE_ICONS' => 'Y')
						);?>
					<!-- </div> -->
				</div>
				<?php if(!defined('HIDE_H1')) { ?>
					<h1 class="header-2" id="pagetitle"><?$APPLICATION->ShowTitle(false);?></h1>
				<?php } ?>
			<?endif?>
			<!--endregion-->
		</div>
	</header>

	<div class="workarea">
		<div class="<?php echo $curPage != SITE_DIR."index.php" ? 'container ' : ''?>bx-content-section">
			<div class="row">
				<div class="bx-content col">