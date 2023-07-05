<?php

namespace App\Core\BPMS\Shared\Entities\Workflow;

final class Actions
{
    private string $event;
    private string $action;
    private string $template;
    private string $sendTo;

    public function __construct(array $action)
    {
        $this->event = $action['event'];
        $this->action = $action['action'];
        $this->template = $action['template'];
        $this->sendTo = $action['send-to'];
    }

    public function dispatch(): void
    {
        $this->findActionClass()->dispatch($this->getSendTo(), $this->getTemplate());
    }

    public function getEvent(): string
    {
        return $this->event;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getTemplate(): string
    {
        return $this->template;
    }

    public function getSendTo(): string
    {
        return $this->sendTo;
    }

    private function findActionClass(): string
    {
        return '';
    }
}
