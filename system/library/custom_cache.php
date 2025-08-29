<?php

class CustomCache {
	/**
	 * Constructor
	 *
	 * @param	string	$adaptor	The type of storage for the cache.
	 * @param	int		$expire		Optional parameters
	 *
 	*/
	public function __construct() {
		
	}
	
    /**
     * Gets a cache by key name.
     *
     * @param	string $key	The cache key name
     *
     * @return	string
     */
	public function set($filename, $value) {
		try
        {
            $file_name = 'cache.' . preg_replace('/[^A-Z0-9\._-]/i', '', $filename) . '.cache';
            
            $writer = fopen(DIR_CACHE . $file_name, "w");
            fwrite($writer, json_encode($value));
            fclose($writer);
        } catch (Exception $e) {
            
        }
	}

	public function get($filename) {
		$file_name = 'cache.' . preg_replace('/[^A-Z0-9\._-]/i', '', $filename) . '.cache';
		
        $cache_file_local = DIR_CACHE . $file_name;
        if(is_file($cache_file_local)) {
            $cache_contents = file_get_contents($cache_file_local);
            if(!empty($cache_contents)) {
                return json_decode($cache_contents, true);
            }
        }
	}

    /**
     * 
     *
     * @param	string	$key	The cache key
     */
	public function delete($key) {
		//return $this->adaptor->delete($key);
	}
}