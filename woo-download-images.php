<?php
/*
Plugin Name: Woo Download Images
Description: Custom plugin
Author: Faraz Ahmed
Author URI: http://farazahmed.co
*/

// block direct access
defined('ABSPATH') or die('No script kiddies please!');

add_shortcode('download_product_images', 'download_product_images');
function download_product_images()
{
	global $product;
	$pid = $product->get_id();
	?>
	<div>
	<form method="get">
		<input type="hidden" value="<?php echo $pid; ?>" name="productid">
	<input type="submit" class="gem-button gem-button-size-small gem-button-style-flat gem-button-text-weight-normal custombutton"   name="ImageDownload" value="Download Product Images">
	</form>
</div>
<?php
}

add_action('plugins_loaded', 'downlodimages');
function downlodimages() {
	ob_start();
	if(isset($_GET['productid']) && !empty($_GET['productid'])) {
		$productid = $_GET['productid'];
		$product = new WC_Product( $productid );
		$prodcutname = $product->get_title();
		$prodcutname = str_replace(' ', '_', $prodcutname);
		$prodcutname = str_replace('-', '_', $prodcutname);
		$prodcutname = str_replace('___', '_', $prodcutname);
		$filename = $prodcutname.'.zip';
		$attachment_ids = $product->get_gallery_image_ids();
		$feature_image = get_attached_file($product->get_image_id());	
	
		$files = array($feature_image);
		foreach($attachment_ids as $attachment_id ) {
			$image_link = get_attached_file($attachment_id);
			array_push($files, $image_link);			
		}
		
		$tmpFile = tempnam(get_stylesheet_directory().'/tmp', '');
	
		$zip = new ZipArchive;
		$zip->open($tmpFile, ZipArchive::CREATE);
		foreach ($files as $file) {
			// download file
			$fileContent = file_get_contents($file);
	
			// $zip->addFromString(basename($file), $fileContent);
			//$zip->addFromString(pathinfo ( $file, PATHINFO_BASENAME), $fileContent);
			$zip->addFile($file, basename($file));	
		}
		
		$zip->close();
		header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
		header("Cache-Control: post-check=0, pre-check=0", false);
		header("Pragma: no-cache");
		header('Content-Transfer-Encoding: binary');
		header('Content-Type: application/zip');
		header('Content-disposition: attachment; filename="'.$filename.'"');
		header('Content-Length: ' . filesize($tmpFile));
		readfile($tmpFile);
		unlink($tmpFile);
		exit;
	}
}