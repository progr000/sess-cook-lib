<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Maksym\SessCook\CookieDriver;

class CookieDriverTest extends TestCase
{
    /** @var string */
    private static $enc_key = 'test-enc-cook-key';
    /** @var CookieDriver */
    private static $instance;

    /**
     * @return void
     */
    public function testGetInstance()
    {
        self::$instance = CookieDriver::getInstance(self::$enc_key);
        $this->assertInstanceOf('Maksym\SessCook\CookieDriver', self::$instance);
    }

    /**
     * @return void
     */
//    public function testMake()
//    {
//        $res = self::$instance->make('test-param', 'test-value');
//        $this->assertTrue(!$res); // TODO: fake, need to think how repair this (but setcookie() in console returns false)
//    }
//
//    /**
//     * @return void
//     */
//    public function testSet()
//    {
//        $res = self::$instance->set('test-param', 'test-value');
//        $this->assertTrue(!$res); // TODO: fake, need to think how repair this (but setcookie() in console returns false)
//    }

    /**
     * @return void
     */
    public function testGetExisted()
    {
        $value_for_test = md5(uniqid('', true));
        $_COOKIE['test-cookie-var'] = openssl_encrypt(
            serialize($value_for_test),
            "AES-128-ECB",
            self::$enc_key
        );
        $res = self::$instance->get('test-cookie-var');
        $this->assertEquals($value_for_test, $res);
    }

    /**
     * @return void
     */
    public function testGetNonExisted()
    {
        $val = self::$instance->get('test-cookie-var-non-exist');
        $this->assertEquals(null, $val);
    }

    /**
     * @return void
     */
    public function testGetNonExistedButDefaultValue()
    {
        $val = self::$instance->get('test-cookie-var-non-exist-but-default', 111);
        $this->assertEquals(111, $val);
    }

    /**
     * @return void
     */
//    public function testDelete()
//    {
//        $_COOKIE['test-cookie-var'] = md5(uniqid('', true));
//        $this->assertTrue(self::$instance->has('test-cookie-var'));
//        self::$instance->delete('test-cookie-var');
//        $this->assertEquals(false, self::$instance->has('test-cookie-var'));
//    }

    /**
     * @return void
     */
    public function testHas()
    {
        $value_for_test = md5(uniqid('', true));
        $_COOKIE['a'] = $value_for_test;
        $this->assertTrue(self::$instance->has('a'));
    }

    /**
     * @return void
     */
    public function testAll()
    {
        $test_data = array(
            'a' => 1,
            'b' => 2,
            'c' => 3,
        );
        foreach ($test_data as $k => $v) {
            $_COOKIE[$k] = openssl_encrypt(serialize($v), "AES-128-ECB", self::$enc_key);
        }
        $all = self::$instance->all();
        $this->assertEquals($test_data, $all);
    }
}