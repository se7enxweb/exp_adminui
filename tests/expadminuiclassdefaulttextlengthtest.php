<?php
/**
 * The limit of the class editor for texts that are kept in ezcontentclass_attribute.data_text1: the column has 255
 * characters from Exponential 6.0.15 on, 50 before.
 *
 *   php tests/expadminuiclassdefaulttextlengthtest.php               reads the files only, without the kernel
 *   php tests/expadminuiclassdefaulttextlengthtest.php <kernel root> also draws the form with that kernel
 *
 *  DL-01 - the limit of the default value of a text line is 255 or 50, chosen by the version of the kernel
 *  DL-02 - no form of the class editor has a fixed limit for data_text1 above 60
 *  DL-03 - with a kernel: the form it draws has the limit of that kernel's column (share/db_schema.dba) and the value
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
dlCheck( preg_match( '/name="ContentClass_ezstring_default_value_[^>]*maxlength="\{cond\((.*), 255, 50 \)\}"/', $form, $found ) === 1
         && strpos( $found[1], "fetch( 'setup', 'major_version' )" ) !== false
         && strpos( $found[1], "fetch( 'setup', 'minor_version' )" ) !== false
         && strpos( $found[1], "fetch( 'setup', 'release' )|ge( 15 )" ) !== false,
         'DL-01 the limit follows the version of the kernel' );

$limits = 0;
$tooLong = array();
foreach ( (array)glob( $directory . '/*.tpl' ) as $file )
{
    preg_match_all( '/<input[^>]*\.data_text1[^>]*maxlength="(\d+)"/', (string)file_get_contents( $file ), $fixed );
    foreach ( $fixed[1] as $limit )
    {
        $limits++;
        if ( (int)$limit > 60 )
            $tooLong[] = basename( $file );
    }
}
dlCheck( $limits > 0 && !$tooLong, "DL-02 no fixed limit for data_text1 is above 60 ($limits limits)" . ( $tooLong ? ': ' . implode( ', ', $tooLong ) : '' ) );

if ( isset( $argv[1] ) )
{
    chdir( $argv[1] );
    require_once $argv[1] . '/autoload.php';
    $schema = array();
    include $argv[1] . '/share/db_schema.dba';
    $length = $schema['ezcontentclass_attribute']['fields']['data_text1']['length'];
    eZModule::setGlobalPathList( array( 'kernel' ) ); // as index.php does; fetch( 'setup', ... ) needs it
    $tpl = eZTemplate::factory();
    $tpl->setVariable( 'class_attribute', array( 'id' => 7, 'data_text1' => 'a "default"', 'data_int1' => 0, 'data_int2' => 0, 'content' => '' ) );
    $html = (string)$tpl->fetch( 'file:' . $directory . '/ezstring.tpl' );
    $drawn = preg_match( '/<input[^>]*name="ContentClass_ezstring_default_value_7"[^>]*>/', $html, $input ) ? $input[0] : $html;
    dlCheck( strpos( $drawn, ' maxlength="' . $length . '"' ) !== false && strpos( $drawn, 'value="a &quot;default&quot;"' ) !== false,
             "DL-03 the form has the limit of this kernel's column ($length): $drawn" );
}

echo $failures ? "FAIL: $failures\n" : "PASS: all\n";
exit( $failures ? 1 : 0 );
