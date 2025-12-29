<?php

namespace Observer;

class FriendObserver implements ObserverInterface {
    public function notify()
    {
        echo "<br>ami notifié";
    }
}