<?php

namespace Nip\FlashData\Tests;

use Bytic\Session\SessionManager;
use Nip\Container\Container;
use Nip\Container\Utility\Container as ContainerUtility;
use Nip\FlashData\FlashData;
use Nip\FlashData\FlashMessages;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

/**
 * Class SymfonySessionTest
 * @package Nip\FlashData\Tests
 */
class SymfonySessionTest extends AbstractTest
{
    /**
     * @var Session
     */
    protected $session;

    protected function setUp(): void
    {
        parent::setUp();
        ContainerUtility::container(true);

        $_SESSION = [];
        $this->session = new Session(new MockArraySessionStorage());
        $manager = new SessionManager();
        $manager->setSession($this->session);
        Container::getInstance()->set('session', $manager);
    }

    protected function tearDown(): void
    {
        $_SESSION = [];
        Container::setInstance(new Container());
        ContainerUtility::container(true);
        parent::tearDown();
    }

    public function test_messages_are_kept_for_the_next_request()
    {
        $this->session->start();
        $messages = new FlashMessages();
        $messages->add('posts', 'success', 'Saved');
        $messages->add('posts', 'success', 'Sent');
        $messages->add('users', 'error', 'Failed');

        self::assertSame([], $_SESSION);
        self::assertFalse($messages->has('posts'));
        $this->nextRequest();

        $messages = new FlashMessages();
        self::assertSame(['success' => ['Saved', 'Sent']], $messages->get('posts'));
        self::assertSame(['error' => ['Failed']], $messages->get('users'));
        $this->nextRequest();

        self::assertFalse((new FlashMessages())->has('posts'));
    }

    public function test_symfony_messages_are_not_touched()
    {
        $this->session->start();
        $this->session->getFlashBag()->add('success', 'From Symfony');
        $data = new FlashData();
        $data->add('key', 'value');
        $data->add('other', 'value');
        $data->remove('other');
        $this->nextRequest();

        $data = new FlashData();
        self::assertSame('value', $data->get('key'));
        self::assertFalse($data->has('other'));
        self::assertSame(['success' => ['From Symfony']], $this->session->getFlashBag()->all());
    }

    public function test_reads_data_saved_in_the_php_session()
    {
        $this->session->start();
        $_SESSION['flash-messages'] = ['posts' => ['success' => ['Saved before the update']]];

        $messages = new FlashMessages();

        self::assertSame(['success' => ['Saved before the update']], $messages->get('posts'));
        self::assertArrayNotHasKey('flash-messages', $_SESSION);
    }

    public function test_does_not_start_the_session()
    {
        $data = new FlashData();
        $data->add('key', 'value');

        self::assertFalse($this->session->isStarted());
        self::assertSame(['key' => 'value'], $_SESSION[FlashData::DEFAULT_SESSION_KEY]);
    }

    protected function nextRequest(): void
    {
        $this->session->save();
        $this->session->start();
    }
}
