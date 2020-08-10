<?php
if (isset($_GET['w'])) {
	$website = html_entity_decode($_GET['w']);
	if (!empty($website)) {
    echo'<base href="http://'.$website.'">';
    echo file_get_contents('http://'.$website);
	}
}
?>

<style>
	<?php 
	if (isset($_GET['c'])) {
		$color = html_entity_decode($_GET['c']);
	} else {
		$color = "red";
	}
	?>
	.outline {
		outline: solid 5px <?php echo $color; ?> !important;
	}
	form button, nav a, nav li *, nav a[class*=button] {outline:initial !important;}
</style>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.0/jquery.min.js"></script>
<script type="text/javascript" src="http://<?php echo $_SERVER['SERVER_NAME'];?>/jquery.scrollTo.min.js"></script>
<script type="text/javascript">
        $(window).load(function() {
            jQuery(function( $ ){
                $('button, a[class*=button], a[class*=btn]').each(function(){
                //If button contains background-color
                if($(this).css('background').length > 0 && ($(this).css('background').indexOf("linear-gradient") >= 0 || $(this).css('background-color') !== "rgba(0, 0, 0, 0)")){
                    $(this).addClass("outline");
                    console.log($(this).css('background'));
					var position = $(element).offset();
                    console.log("elements position on the page:" + position);
                }
                });
            $('body').scrollTo('.outline:first-child');
        });
        });
</script>