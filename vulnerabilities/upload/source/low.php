<?php

if( isset( $_POST[ 'Upload' ] ) ) {
	// Where are we going to be writing to?
	$target_path  = DVWA_WEB_PAGE_TO_ROOT . "hackable/uploads/";
	$target_path .= basename( $_FILES[ 'uploaded' ][ 'name' ] );

	// Can we move the file to the upload folder?
        $ext = strtolower(pathinfo($_FILES['uploaded']['name'], PATHINFO_EXTENSION));
        $mime = mime_content_type($_FILES['uploaded']['tmp_name']);
        if (!in_array($ext, ['jpg','jpeg','png']) || ! in_array(!$mime, ['image/jpeg', 'image/png'])) {
              die ('Tipo de archivo no permitido');
        }
        
	if( !move_uploaded_file( $_FILES[ 'uploaded' ][ 'tmp_name' ], $target_path ) ) {
		// No
		$html .= '<pre>Your image was not uploaded.</pre>';
	}
	else {
		// Yes!
		$html .= "<pre>{$target_path} succesfully uploaded!</pre>";
	}
}

?>
