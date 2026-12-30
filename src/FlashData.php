<?php

namespace Nip\FlashData;

use Nip\Container\Container;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;

/**
 * Nip Framework
 *
 * LICENSE
 *
 * This source file is subject to the license that is bundled
 * with this package in the file LICENSE.txt.
 *
 * @category   Nip
 * @copyright  2009 Nip Framework
 * @version    SVN: $Id: Flash.php 14 2009-04-13 11:24:22Z victor.stanciu $
 */

class FlashData
{
    protected $previous = [];
    protected $next = [];

    public const  DEFAULT_SESSION_KEY = 'flash-data';

    protected $sessionKey = self::DEFAULT_SESSION_KEY;

    /**
     * FlashData constructor.
     */
    public function __construct()
    {
        $this->read();
    }

    /**
     * Take the data saved by the previous request.
     *
     * $_SESSION is always read, because data may be saved there before the Symfony session starts.
     */
    public function read()
    {
        $flashBag = $this->flashBag();
        if ($flashBag !== null) {
            $this->previous = $flashBag->get($this->sessionKey);
        }

        if (isset($_SESSION[$this->sessionKey])) {
            $data = $_SESSION[$this->sessionKey];
            if (is_array($data)) {
                $this->previous = $data + $this->previous;
            }
            unset($_SESSION[$this->sessionKey]);
        }
    }

    public function has($var)
    {
        return isset($this->previous[trim($var)]);
    }

    public function get($var)
    {
        return $this->previous[trim($var)] ?? null;
    }

    public function add($var, $value)
    {
        $this->next[trim($var)] = $value;
        $this->write();
    }

    protected function write()
    {
        $flashBag = $this->flashBag();
        if ($flashBag !== null) {
            $flashBag->set($this->sessionKey, $this->next);
            unset($_SESSION[$this->sessionKey]);
            return;
        }

        $_SESSION[$this->sessionKey] = $this->next;
    }

    /**
     * The flash bag of the Symfony session started by bytic/session. Without one, $_SESSION is used directly.
     *
     * A session that is not started yet is left alone, so that reading flash data never starts one.
     *
     * @return FlashBagInterface|null
     */
    protected function flashBag()
    {
        $container = $this->container();
        if (!is_object($container) || !$container->has('session')) {
            return null;
        }

        $manager = $container->get('session');
        if (!is_object($manager) || !method_exists($manager, 'isStarted') || !$manager->isStarted()) {
            return null;
        }

        $session = method_exists($manager, 'getSession') ? $manager->getSession() : $manager;

        return method_exists($session, 'getFlashBag') ? $session->getFlashBag() : null;
    }

    /**
     * @return \Psr\Container\ContainerInterface|null
     */
    private function container()
    {
        // Not app(), which would keep this container even if the application replaces it later
        if (class_exists(Container::class)) {
            return Container::getInstance();
        }

        return function_exists('app') ? app() : null;
    }

    public function remove($var)
    {
        unset($this->next[trim($var)]);
        $this->write();
    }

    protected function clear()
    {
        $this->next = [];
    }
}
