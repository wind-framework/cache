<?php

namespace Wind\Cache;

use Wind\Redis\Redis;

/**
 * Cache base on Redis
 */
class RedisCache extends BaseCache implements \Psr\SimpleCache\CacheInterface
{

    private $redis;

    public function __construct(Redis $redis)
    {
        parent::init();
        $this->redis = $redis;
    }

    public function get(string $key, mixed $default=null): mixed
    {
        $data = $this->redis->get($this->prefix.$key);
        return $data !== null ? unserialize($data) : $default;
    }

    public function set(string $key, mixed $value, null|int|\DateInterval $ttl=null): bool
    {
        $value = serialize($value);
        $ttl = $this->normalizeTTL($ttl);
        return $this->redis->set($this->prefix.$key, $value, $ttl);
    }

    public function delete(string $key): bool
    {
        return $this->redis->del($this->prefix.$key) > 0;
    }

    public function clear(): bool
    {
        // TODO: Implement clear() method.
    }

    public function getMultiple(iterable $keys, mixed $default = null): iterable
    {
        $keys = is_array($keys) ? array_values($keys) : iterator_to_array($keys, false);
        $arr = $this->redis->mGet($this->keys($keys));
        $data = [];
        foreach ($keys as $i => $k) {
            $data[$k] = isset($arr[$i]) ? unserialize($arr[$i]) : $default;
        }
        return $data;
    }

    public function setMultiple(iterable $values, null|int|\DateInterval $ttl = null): bool
    {
        $ttl = $this->normalizeTTL($ttl);
        $mValues = [];
        foreach ($values as $k => $v) {
            $mValues[$this->prefix.$k] = serialize($v);
        }

        if ($ttl !== null) {
            foreach ($mValues as $k => $v) {
                $this->redis->set($k, $v, $ttl);
            }
            return true;
        }

        return $this->redis->mSet($mValues);
    }

    public function deleteMultiple(iterable $keys): bool
    {
        $keys = $this->keys($keys);
        return $keys === [] ? true : $this->redis->del(...$keys) > 0;
    }

    public function has(string $key): bool
    {
        return $this->redis->exists($this->prefix.$key);
    }
}
