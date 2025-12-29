<?php

namespace Observer;

class SubscriberObserver implements ObserverInterface {
    public function notify()
    {
        echo "<br>Subscriber notifié";
    }
}