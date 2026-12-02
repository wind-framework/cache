<?php

namespace Wind\Cache;

use Psr\SimpleCache\CacheInterface;
use Wind\Memcache\Memcache;

/**
 * Cache base on Memcache
 */
class MemcacheCache extends BaseCache implements CacheInterface
{

    public function __construct(private Memcache $memcache)
    {
        parent::init();
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $data = $this->memcache->get($this->prefix.$key);
        return $data !== false ? unserialize($data) : $default;
    }

    public function set(string $key, mixed $value, null|int|\DateInterval $ttl = null): bool
    {
        $value = serialize($value);
        $ttl = $this->normalizeTTL($ttl);
        return $this->memcache->set($this->prefix.$key, $value, $ttl) !== false;
    }

    public function delete(string $key): bool
    {
        return $this->memcache->delete($this->prefix.$key) !== false;
    }

    public function clear(): bool
    {
        return $this->memcache->flush() !== false;
    }

    public function getMultiple(iterable $keys, mixed $default = null): iterable
    {
        $data = [];
        foreach ($keys as $k) {
            $data[$k] = $this->get($k, $default);
        }
        return $data;
    }

    public function setMultiple(iterable $values, null|int|\DateInterval $ttl = null): bool
    {
        foreach ($values as $k => $v) {
            $this->set($k, $v, $ttl);
        }
        return true;
    }

    public function deleteMultiple(iterable $keys): bool
    {
        foreach ($keys as $k) {
            $this->delete($k);
        }
        return true;
    }

    public function has(string $key): bool
    {
        return $this->memcache->get($this->prefix.$key) !== false;
    }

}
