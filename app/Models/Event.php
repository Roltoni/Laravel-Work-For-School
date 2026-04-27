<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    private $title;
    private $date;
    private $attendeeCount;
    private $maxAttendeeCount;

    public function __construct($title,$date,$attendeeCount) {
        $this->title = $title;
        $this->date = $date;
        $this->attendeeCount = $attendeeCount;
    }
    public function showAttendeeCount(){
        echo "\n". $this->attendeeCount."\n";
    }
    public function addAttendee($attendee){
        if ($this->attendeeCount + $attendee > $this->maxAttendeeCount) {
            echo "Cannot exceed max attendee count!";
            return;
        }
       $this->attendeeCount += $attendee;
    }
    public function setMaxAttendeeCount($max){
        $this->maxAttendeeCount = $max;
    }   
    public static function create($dati){
        return new self(
            $dati['title'],
            $dati['date'],
            $dati['attendeeCount']
        );
    }
}
