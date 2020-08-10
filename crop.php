<!--https://codepedia.info/convert-html-to-image-in-jquery-div-or-table-to-jpg-png/ -->
<script src="./html2canvas.min.js"></script>
<!-- https://github.com/hongru/canvas2image/blob/master/canvas2image.js -->
<script src="./canvas2image.js"></script>
    <?php
        // Your code starts here somehwere, now close the PHP tag
        if (isset($_GET['w'])) {
            $website = html_entity_decode($_GET['w']);
            if (!empty($website)) {
           // echo '<iframe src="http://'.$website.'" id="iframe" width="100%" height="100vh" scrolling="yes" style="border:none;"></iframe>';
           echo'<base href="http://'.$website.'">';
        echo file_get_contents('http://'.$website);
            }
        }
    ?>
	<style>
		<?php if (isset($_GET['c'])) {
		$color = html_entity_decode($_GET['c']);
		} else {
		$color = "red";
		}
		if (isset($_GET['b'])) {
		$border= html_entity_decode($_GET['b']);
		} else {
		$border=5;
		}
		?>
		.outline {
		outline: solid <?php echo $border; ?>px <?php echo $color; ?> !important;
		}
		form button, nav a, nav li *, nav a[class*=button] {outline:initial !important;}
	</style>
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.0/jquery.min.js"></script>
	<script type="text/javascript" src="http://<?php echo $_SERVER['SERVER_NAME'];?>/jquery.scrollTo.min.js"></script>
	<script type="text/javascript">
	$(window).load(function() {
		jQuery(function( $ ){
			// global variables
			var element; 
			var getCanvas; 
			var imgsource;
			$('button, a[class*=button], a[class*=btn]').each(function(){
				var element = $(this);
				//If button contains background-color
				if($(this).css('background').length > 0 && ($(this).css('background').indexOf("linear-gradient") >= 0 || $(this).css('background-color') !== "rgba(0, 0, 0, 0)")){
					$(this).addClass("outline");
					//console.log($(this).css('background'));
					// $('body').scrollTo('.outline');

					/* https://codepedia.info/convert-html-to-image-in-jquery-div-or-table-to-jpg-png/*/
					/*https://stackoverflow.com/questions/21398731/jquery-ajax-upload-image-and-save-to-folder*/
					html2canvas($(this), {
						onrendered: function (canvas) {
							getCanvas = canvas;
							console.log('canvas success' +getCanvas);
							
							$.post('./upload.php',
                            {
                                img : canvas.toDataURL("image/png")
                            }, function(data) {
                                console.log(data);
                            });
						}
					});
			
				}
			});
		});
	});
	</script>