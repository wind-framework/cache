<?php

namespace Wind\Cache;

abstract class BaseCache
{

    protected string $prefix;

    protected function init()
    {
        $this->prefix = config('cache.prefix', '');
    }

    /**
     * 为批量操作的 key 统一加上前缀
     *
     * @param iterable $keys
     * @return array
     */
    protected function keys(iterable $keys): array
    {
        $result = [];
        foreach ($keys as $key) {
            $result[] = $this->prefix.$key;
        }
        return $result;
    }

    protected function normalizeTTL(null|int|\DateInterval $ttl=null)
    {
        if ($ttl instanceof \DateInterval) {
            $ref = new \DateTimeImmutable();
            $ttl = $ref->add($ttl)->getTimestamp() - $ref->getTimestamp();
        }

        if ($ttl !== null && $ttl <= 0) {
            $ttl = null;
        }

        return $ttl;
    }

}
