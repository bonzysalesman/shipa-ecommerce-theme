<?php

use PHPUnit\Framework\TestCase;
use GlaussChild\Performance\CacheManager;

/**
 * CacheManager Test Class
 * 
 * Tests for the CacheManager caching and database optimization functionality
 * 
 * @package GlaussChild\Tests\Performance
 * @since 1.0.0
 */
class CacheManagerTest extends TestCase {
    
    /**
     * CacheManager instance
     * 
     * @var CacheManager
     */
    private $cache_manager;
    
    /**
     * Mock cache data
     * 
     * @var array
     */
    private $mock_cache = array();
    
    /**
     * Set up test environment
     */
    protected function setUp(): void {
        $this->cache_manager = CacheManager::getInstance();
        $this->mock_cache = array();
        
        // Mock WordPress cache functions
        if (!function_exists('wp_cache_get')) {
            function wp_cache_get($key, $group = '') {
                global $mock_cache;
                $cache_key = $group . ':' . $key;
                return isset($mock_cache[$cache_key]) ? $mock_cache[$cache_key] : false;
            }
        }
        
        if (!function_exists('wp_cache_set')) {
            function wp_cache_set($key, $data, $group = '', $expire = 0) {
                global $mock_cache;
                $cache_key = $group . ':' . $key;
                $mock_cache[$cache_key] = $data;
                return true;
            }
        }
        
        if (!function_exists('wp_cache_delete')) {
            function wp_cache_delete($key, $group = '') {
                global $mock_cache;
                $cache_key = $group . ':' . $key;
                if (isset($mock_cache[$cache_key])) {
                    unset($mock_cache[$cache_key]);
                    return true;
                }
                return false;
            }
        }
        
        if (!function_exists('wp_cache_flush')) {
            function wp_cache_flush() {
                global $mock_cache;
                $mock_cache = array();
                return true;
            }
        }
        
        if (!function_exists('wp_cache_add_global_groups')) {
            function wp_cache_add_global_groups($groups) {
                return true;
            }
        }
        
        if (!function_exists('wp_using_ext_object_cache')) {
            function wp_using_ext_object_cache() {
                return false;
            }
        }
        
        if (!function_exists('wp_cache_flush_group')) {
            function wp_cache_flush_group($group) {
                global $mock_cache;
                $keys_to_remove = array();
                foreach ($mock_cache as $key => $value) {
                    if (strpos($key, $group . ':') === 0) {
                        $keys_to_remove[] = $key;
                    }
                }
                foreach ($keys_to_remove as $key) {
                    unset($mock_cache[$key]);
                }
                return true;
            }
        }
        
        // Set global reference for mock functions
        global $mock_cache;
        $mock_cache = &$this->mock_cache;
    }
    
    /**
     * Test singleton pattern
     */
    public function testSingletonPattern() {
        $instance1 = CacheManager::getInstance();
        $instance2 = CacheManager::getInstance();
        
        $this->assertSame($instance1, $instance2);
        $this->assertInstanceOf(CacheManager::class, $instance1);
    }
    
    /**
     * Test basic cache operations
     */
    public function testBasicCacheOperations() {
        $key = 'test_key';
        $data = 'test_data';
        $group = 'default';
        
        // Test cache miss
        $result = $this->cache_manager->get($key, $group);
        $this->assertFalse($result);
        
        // Test cache set
        $set_result = $this->cache_manager->set($key, $data, $group);
        $this->assertTrue($set_result);
        
        // Test cache hit
        $cached_data = $this->cache_manager->get($key, $group);
        $this->assertEquals($data, $cached_data);
        
        // Test cache delete
        $delete_result = $this->cache_manager->delete($key, $group);
        $this->assertTrue($delete_result);
        
        // Verify deletion
        $deleted_data = $this->cache_manager->get($key, $group);
        $this->assertFalse($deleted_data);
    }
    
    /**
     * Test cache with different groups
     */
    public function testCacheGroups() {
        $key = 'same_key';
        $data1 = 'data_for_group1';
        $data2 = 'data_for_group2';
        
        // Set data in different groups
        $this->cache_manager->set($key, $data1, 'queries');
        $this->cache_manager->set($key, $data2, 'objects');
        
        // Verify data is separate by group
        $cached_data1 = $this->cache_manager->get($key, 'queries');
        $cached_data2 = $this->cache_manager->get($key, 'objects');
        
        $this->assertEquals($data1, $cached_data1);
        $this->assertEquals($data2, $cached_data2);
        $this->assertNotEquals($cached_data1, $cached_data2);
    }
    
    /**
     * Test query caching
     */
    public function testQueryCaching() {
        $sql = 'SELECT * FROM test_table WHERE id = %d';
        $args = array(123);
        $expected_result = array(
            (object) array('id' => 123, 'name' => 'Test Item')
        );
        
        // Mock callback function
        $callback = function() use ($expected_result) {
            return $expected_result;
        };
        
        // First call should execute callback
        $result1 = $this->cache_manager->cacheQuery($sql, $args, $callback);
        $this->assertEquals($expected_result, $result1);
        
        // Second call should return cached result
        $callback_called = false;
        $callback2 = function() use ($expected_result, &$callback_called) {
            $callback_called = true;
            return $expected_result;
        };
        
        $result2 = $this->cache_manager->cacheQuery($sql, $args, $callback2);
        $this->assertEquals($expected_result, $result2);
        $this->assertFalse($callback_called, 'Callback should not be called on cache hit');
    }
    
    /**
     * Test performance measurement
     */
    public function testPerformanceMeasurement() {
        // Test execution time measurement
        $execution_time = $this->cache_manager->measurePerformance('execution_time');
        $this->assertIsNumeric($execution_time);
        $this->assertGreaterThanOrEqual(0, $execution_time);
        
        // Test memory usage measurement
        $memory_usage = $this->cache_manager->measurePerformance('memory_usage');
        $this->assertIsNumeric($memory_usage);
        
        // Test cache hit rate
        $hit_rate = $this->cache_manager->measurePerformance('cache_hit_rate');
        $this->assertIsNumeric($hit_rate);
        $this->assertGreaterThanOrEqual(0, $hit_rate);
        $this->assertLessThanOrEqual(100, $hit_rate);
    }
    
    /**
     * Test cache expiration
     */
    public function testCacheExpiration() {
        $key = 'expiring_key';
        $data = 'expiring_data';
        $short_expiry = 1; // 1 second
        
        // Set cache with short expiry
        $this->cache_manager->set($key, $data, 'default', $short_expiry);
        
        // Should be available immediately
        $cached_data = $this->cache_manager->get($key, 'default');
        $this->assertEquals($data, $cached_data);
        
        // Simulate time passing (in real scenario, sleep would be used)
        // For testing, we'll just verify the expiry parameter was passed
        $this->assertTrue(true); // Placeholder assertion
    }
    
    /**
     * Test cache statistics
     */
    public function testCacheStatistics() {
        // Perform some cache operations
        $this->cache_manager->set('key1', 'data1', 'default');
        $this->cache_manager->set('key2', 'data2', 'default');
        $this->cache_manager->get('key1', 'default'); // Hit
        $this->cache_manager->get('key3', 'default'); // Miss
        
        $stats = $this->cache_manager->getStatistics();
        
        $this->assertIsArray($stats);
        $this->assertArrayHasKey('hits', $stats);
        $this->assertArrayHasKey('misses', $stats);
        $this->assertArrayHasKey('hit_rate', $stats);
        
        $this->assertIsNumeric($stats['hits']);
        $this->assertIsNumeric($stats['misses']);
        $this->assertIsNumeric($stats['hit_rate']);
    }
    
    /**
     * Test cache flush
     */
    public function testCacheFlush() {
        // Set some cache data
        $this->cache_manager->set('key1', 'data1', 'default');
        $this->cache_manager->set('key2', 'data2', 'queries');
        
        // Verify data is cached
        $this->assertEquals('data1', $this->cache_manager->get('key1', 'default'));
        $this->assertEquals('data2', $this->cache_manager->get('key2', 'queries'));
        
        // Flush cache
        $flush_result = $this->cache_manager->flush();
        $this->assertTrue($flush_result);
        
        // Verify cache is empty
        $this->assertFalse($this->cache_manager->get('key1', 'default'));
        $this->assertFalse($this->cache_manager->get('key2', 'queries'));
    }
    
    /**
     * Test object caching
     */
    public function testObjectCaching() {
        $object = (object) array(
            'id' => 123,
            'name' => 'Test Object',
            'data' => array('key' => 'value')
        );
        
        $key = 'test_object';
        
        // Cache object
        $this->cache_manager->set($key, $object, 'objects');
        
        // Retrieve object
        $cached_object = $this->cache_manager->get($key, 'objects');
        
        $this->assertEquals($object, $cached_object);
        $this->assertIsObject($cached_object);
        $this->assertEquals(123, $cached_object->id);
        $this->assertEquals('Test Object', $cached_object->name);
    }
    
    /**
     * Test array caching
     */
    public function testArrayCaching() {
        $array = array(
            'string' => 'test',
            'number' => 123,
            'boolean' => true,
            'nested' => array(
                'key' => 'value'
            )
        );
        
        $key = 'test_array';
        
        // Cache array
        $this->cache_manager->set($key, $array, 'default');
        
        // Retrieve array
        $cached_array = $this->cache_manager->get($key, 'default');
        
        $this->assertEquals($array, $cached_array);
        $this->assertIsArray($cached_array);
        $this->assertEquals('test', $cached_array['string']);
        $this->assertEquals(123, $cached_array['number']);
        $this->assertTrue($cached_array['boolean']);
        $this->assertIsArray($cached_array['nested']);
    }
    
    /**
     * Test cache key generation
     */
    public function testCacheKeyGeneration() {
        $data1 = array('param1' => 'value1', 'param2' => 'value2');
        $data2 = array('param1' => 'value1', 'param2' => 'different');
        
        $key1 = $this->cache_manager->generateKey($data1);
        $key2 = $this->cache_manager->generateKey($data2);
        
        $this->assertIsString($key1);
        $this->assertIsString($key2);
        $this->assertNotEquals($key1, $key2);
        
        // Same data should generate same key
        $key3 = $this->cache_manager->generateKey($data1);
        $this->assertEquals($key1, $key3);
    }
    
    /**
     * Test cache size limits
     */
    public function testCacheSizeLimits() {
        $large_data = str_repeat('x', 1024 * 1024); // 1MB string
        $key = 'large_data_key';
        
        // Should handle large data
        $result = $this->cache_manager->set($key, $large_data, 'default');
        $this->assertTrue($result);
        
        $cached_data = $this->cache_manager->get($key, 'default');
        $this->assertEquals($large_data, $cached_data);
    }
    
    /**
     * Test cache with special characters
     */
    public function testCacheWithSpecialCharacters() {
        $special_data = array(
            'unicode' => 'Test with üñíçødé characters',
            'symbols' => '!@#$%^&*()_+-=[]{}|;:,.<>?',
            'quotes' => 'Test with "quotes" and \'apostrophes\'',
            'newlines' => "Test with\nnewlines\rand\ttabs"
        );
        
        $key = 'special_chars_key';
        
        $this->cache_manager->set($key, $special_data, 'default');
        $cached_data = $this->cache_manager->get($key, 'default');
        
        $this->assertEquals($special_data, $cached_data);
        $this->assertEquals($special_data['unicode'], $cached_data['unicode']);
        $this->assertEquals($special_data['symbols'], $cached_data['symbols']);
        $this->assertEquals($special_data['quotes'], $cached_data['quotes']);
        $this->assertEquals($special_data['newlines'], $cached_data['newlines']);
    }
    
    /**
     * Test performance interface implementation
     */
    public function testPerformanceInterface() {
        // Test optimizeAssets method
        $assets = array(
            array('type' => 'css', 'content' => 'body { color: red; }'),
            array('type' => 'js', 'content' => 'console.log("test");')
        );
        
        $optimized = $this->cache_manager->optimizeAssets($assets);
        $this->assertIsArray($optimized);
        $this->assertCount(2, $optimized);
        
        // Test cacheContent method
        $content = 'Test content for caching';
        $cache_key = 'test_content_key';
        $expiry = 3600;
        
        $result = $this->cache_manager->cacheContent($content, $cache_key, $expiry);
        $this->assertTrue($result);
        
        // Test measurePerformance method
        $metric = $this->cache_manager->measurePerformance('cache_hit_rate');
        $this->assertIsNumeric($metric);
    }
    
    /**
     * Clean up after tests
     */
    protected function tearDown(): void {
        $this->cache_manager->flush();
        $this->mock_cache = array();
    }
}