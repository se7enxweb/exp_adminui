<?php
/**
 * The limit of the class editor for texts that are kept in ezcontentclass_attribute.data_text1, which has 255
 * characters. Reads the files only, without the kernel.
 *
 *   php tests/expadminuiclassdefaulttextlengthtest.php
 *
 *  DL-01 - the default value of a text line takes 255 characters, as in the kernel's own form
 *  DL-02 - no form of the class editor offers more for data_text1 than fits
 */

$failures = 0;
function dlCheck( $ok, $message )
{
    global $failures;
    echo ( $ok ? 'PASS' : 'FAIL' ), ": $message\n";
    if ( !$ok )
        $failures++;
}

$directory = dirname( __DIR__ ) . '/design/adminui/templates/class/datatype/edit';
$form = (string)@file_get_contents( $directory . '/ezstring.tpl' );
dlCheck( preg_match( '/name="ContentClass_ezstring_default_value_[^>]*maxlength="(\d+)"/', $form, $found ) === 1 && $found[1] === '255',
         'DL-01 the default value of a text line takes 255 characters' );

$limits = 0;
$tooLong = array();
foreach ( (array)glob( $directory . '/*.tpl' ) as $file )
{
    preg_match_all( '/<input[^>]*\.data_text1[^>]*maxlength="(\d+)"/', (string)file_get_contents( $file ), $found );
    foreach ( $found[1] as $limit )
    {
        $limits++;
        if ( (int)$limit > 255 )
            $tooLong[] = basename( $file );
    }
}
dlCheck( $limits > 1 && !$tooLong, "DL-02 no form offers more for data_text1 than fits ($limits limits)" . ( $tooLong ? ': ' . implode( ', ', $tooLong ) : '' ) );

echo $failures ? "FAIL: $failures\n" : "PASS: all\n";
exit( $failures ? 1 : 0 );
