<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Maksym\SessCook\SessionDriver;

class SessionDriverTest extends TestCase
{
    /** @var SessionDriver */
    private static $instance;

    /** @var array */
    private $put = array(
        'a' => 1,
        'b' => 2,
        'c' => 3,
    );

    /**
     * @return void
     */
    public function testGetInstance()
    {
        self::$instance = SessionDriver::getInstance('app-small-framework');
        $this->assertInstanceOf('Maksym\SessCook\SessionDriver', self::$instance);
    }

    /**
     * @return void
     */
    public function testSet()
    {
        $test_value = md5(uniqid('', true));
        $ret = self::$instance->set('test-param-to-set', $test_value);
        $this->assertTrue($ret);
        $this->assertEquals($test_value, self::$instance->get('test-param-to-set'));
    }

    /**
     * @return void
     */
    public function testGetExisted()
    {
        $_SESSION['app-small-framework']['test-session-var-to-set'] = md5(uniqid('', true));
        $value = self::$instance->get('test-session-var-to-set');

        $this->assertEquals($_SESSION['app-small-framework']['test-session-var-to-set'], $value);
    }

    /**
     * @return void
     */
    public function testGetNonExisted()
    {
        $val = self::$instance->get('test-session-var-non-exist');
        $this->assertEquals(null, $val);
    }

    /**
     * @return void
     */
    public function testGetNonExistedButDefaultValue()
    {
        $val = self::$instance->get('test-session-var-non-exist', 111);
        $this->assertEquals(111, $val);
    }

    /**
     * @return void
     */
    public function testPut()
    {
        $ret = self::$instance->put($this->put);
        $this->assertTrue($ret);
        $this->assertEquals(1, self::$instance->get('a'));
        $this->assertEquals(2, self::$instance->get('b'));
        $this->assertEquals(3, self::$instance->get('c'));
    }

    /**
     * @return void
     */
    public function testDelete()
    {
        self::$instance->set('for-delete', 'test');
        $this->assertEquals('test', self::$instance->get('for-delete'));
        self::$instance->delete('for-delete');
        $this->assertNull(self::$instance->get('for-delete'));
    }

    /**
     * @return void
     */
    public function testClear()
    {
        $this->testPut();
        self::$instance->clear();
        $this->assertEmpty(self::$instance->all());
    }

    /**
     * @return void
     */
    public function testHas()
    {
        $this->testPut();
        $this->assertTrue(self::$instance->has('a'));
        $this->assertTrue(self::$instance->has('b'));
        $this->assertTrue(self::$instance->has('c'));
    }

    /**
     * @return void
     */
    public function testAll()
    {
        $this->testPut();
        $res = self::$instance->all();
        self::assertEquals($this->put, $res);
    }
}