<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
				</div>
			</div>
		</div><!--end .container.bx-content-section-->
	</div><!--end .workarea-->

	<footer class="footer">
		<div class="container">
			<div class="footer-logo">
				<a class="footer__logo" href="<?=SITE_DIR?>">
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
			<div class="footer-info t-control-m">
				<span class="copyright">© 2025, «Название компании»</span>
				<a href="/" class="footer__link">Политика конфиденциальности</a>
				<a href="/" class="footer__link">Реквизиты</a>
				<div><a href="/" class="footer__link">Разработано в Вятка IT</a></div>

			</div>
		</div>
	</footer>
</div> 


<script>
	BX.ready(function(){
		var upButton = document.querySelector('[data-role="eshopUpButton"]');
		BX.bind(upButton, "click", function(){
			var windowScroll = BX.GetWindowScrollPos();
			(new BX.easing({
				duration : 500,
				start : { scroll : windowScroll.scrollTop },
				finish : { scroll : 0 },
				transition : BX.easing.makeEaseOut(BX.easing.transitions.quart),
				step : function(state){
					window.scrollTo(0, state.scroll);
				},
				complete: function() {
				}
			})).animate();
		})
	});
</script>
</body>
</html>