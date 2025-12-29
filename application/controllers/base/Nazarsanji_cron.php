<?php
class Nazarsanji_cron extends CI_Controller
{
    protected $ersalha = [];
    protected $ersaleMojadad = false;

    public function send_nazarsanji_sms_messages()
    {
        $messages = [];

        $link = site_url('forms/nazarsanji/index/');

        try {
            $persons = $this->getWaitingPersons();

            if(count($persons) < 1){
                echo "No waiting person to send survey form.<br/>";
                return;
            }

            log_message("debug", "WaitingPersons: " . print_r($persons, true));
            
            foreach ($persons as $waitingPerson) {
                $ersal = $this->getErsal($waitingPerson->guid_nazarsanji_ersal);

                $person = new Person_model($waitingPerson->id_person);

                if(!$person){
                    $waitingPerson->vaziat = Nazarsanji_ersal_person_vaziat_model::VAZIAT_NOT_SENT;
                    $waitingPerson->save();
                    continue;
                }

                if(!validate_mobile($person->mobile)){
                    $waitingPerson->vaziat = Nazarsanji_ersal_person_vaziat_model::VAZIAT_NOT_SENT;
                    $waitingPerson->mobile = $person->mobile;
                    $waitingPerson->save();
                    continue;
                }

                $urlShortener = new Url_shortener_model();
                $urlShortener->long_url = $link . $waitingPerson->guid;
                $urlShortener->save();

                switch($ersal->noe_girandeha){
                    case Nazarsanji_ersal_model::NOE_GIRANDEHA_PARENTS:
                        $waitingPerson->sms_text = $this->getSendToParentSmsText($waitingPerson, $person, $urlShortener);
                        break;

                    case Nazarsanji_ersal_model::NOE_GIRANDEHA_PERSONELS:
                        $waitingPerson->sms_text = $this->getSendToPersonnelSmsText($waitingPerson, $person, $urlShortener);
                        break;

                    case Nazarsanji_ersal_model::NOE_GIRANDEHA_STUDENTS:
                        $waitingPerson->sms_text = $this->getSendToStudentsSmsText($waitingPerson, $person, $urlShortener);
                        break;
                }

                if(!$this->ersaleMojadad){
                    $waitingPerson->vaziat = Nazarsanji_ersal_person_vaziat_model::VAZIAT_SENT;
                } else {
                    $waitingPerson->vaziate_ersale_mojadad = Nazarsanji_ersal_person_vaziat_model::VAZIAT_SENT;
                }

                $waitingPerson->mobile = $person->mobile;
                $waitingPerson->save();
                
                $sms = Sms_model::CREATE($person->mobile, $waitingPerson->sms_text);
                if ($sms) {
                    $messages[] = $sms;
                }
            }
        } catch (Exception $e) {
            echo "<br/>Exception:";
            print_r($e);
            echo "<br/>";
            throw $e;
        } finally {
            if (count($messages) > 0) {
                Sms_model::SAVE_MESSAGES($messages);
            }
            echo "<br/>done!<br/>";
        }
    }

    // ------------------------------------------------------------------------

    protected function getWaitingPersons()
    {
        $now = new Datetime();

        $guid_ersalha = [];
        $query = $this->db->select("guid")
            ->from(Nazarsanji_ersal_model::DB_TABLE)
            ->where('datetime_ersal <= ', $now->format("Y-m-d H:i:s"))
            ->get();
        if($query->num_rows() > 0){
            foreach($query->result() as $row){
                $guid_ersalha[] = $row->guid;
            }
        }

        $nazarsanji_ersal_person_vaziats = [];

        if(count($guid_ersalha) > 0){
            $nazarsanji_ersal_person_vaziats = Nazarsanji_ersal_person_vaziat_model::FIND([
                'page_size' => 40,
                'vaziat' => Nazarsanji_ersal_person_vaziat_model::VAZIAT_WAITING,
                'guid_nazarsanji_ersal'=>$guid_ersalha
            ]);
        }

        if (count($nazarsanji_ersal_person_vaziats) < 1){
            $guid_ersalha = [];
            $query = $this->db->select("guid")
                ->from(Nazarsanji_ersal_model::DB_TABLE)
                ->where("ersale_mojadad", 1)
                ->where('datetime_ersale_mojadad <= ', $now->format("Y-m-d H:i:s"))
                ->get();
            if($query->num_rows() > 0){
                foreach($query->result() as $row){
                    $guid_ersalha[] = $row->guid;
                }
            }

            if(count($guid_ersalha) > 0){
                $query = $this->db->select('guid_nazarsanji_ersal_person')
                    ->from(Nazarsanji_form_result_model::DB_TABLE)
                    ->where_in('guid_nazarsanji_ersal', $guid_ersalha)
                    ->get();
                $guid_nazarsanji_ersal_persons = [];
                if($query->num_rows() > 0){
                    foreach($query->result() as $row){
                        if(!in_array($row->guid_nazarsanji_ersal_person, $guid_nazarsanji_ersal_persons)){
                            $guid_nazarsanji_ersal_persons[] = $row->guid_nazarsanji_ersal_person;
                        }
                    }
                }
                if(count($guid_nazarsanji_ersal_persons) > 0){
                    $nazarsanji_ersal_person_vaziats = Nazarsanji_ersal_person_vaziat_model::FIND([
                        'page_size' => 40,
                        'vaziat' => Nazarsanji_ersal_person_vaziat_model::VAZIAT_SENT,
                        'vaziate_ersale_mojadad' => Nazarsanji_ersal_person_vaziat_model::VAZIAT_WAITING,
                        'guid_nazarsanji_ersal'=>$guid_ersalha,
                        'not_guid'=>$guid_nazarsanji_ersal_persons
                    ]);
                    $this->ersaleMojadad = true;
                }
            }

        }

        return $nazarsanji_ersal_person_vaziats;
    }

    // ------------------------------------------------------------------------

    protected function getErsal($ersalGuid)
    {
        if(!array_key_exists($ersalGuid, $this->ersalha)){
            $ersal = Nazarsanji_ersal_model::FIND([
                'page_size'=>1,
                'guid'=>$ersalGuid
            ]);
            if($ersal){
                $this->ersalha[$ersal->guid] = $ersal;
            }
        }

        if(array_key_exists($ersalGuid, $this->ersalha)){
            return $this->ersalha[$ersalGuid];
        }
        
        return null;
    }

    // ------------------------------------------------------------------------
    /**
     * @param \Nazarsanji_ersal_person_vaziat_model $waitingPerson
     * @param \Person_model $person
     * @param \Url_shortener_model $urlShortener
     * @return string
     */
    protected function getSendToParentSmsText($waitingPerson, $person, $urlShortener)
    {
        $student = Student_model::FIND([
            'page_size' => 1,
            'guid' => $waitingPerson->guid_student
        ]);
        $person_student = new Person_model($student->id_person);

        $parent_full_name = Person_model::GET_FULL_NAME($person);
        $student_full_name = Person_model::GET_FULL_NAME($person_student);

        $sms_text = Sms_template_model::COMPILE($waitingPerson->sms_text, [
            'link' => $urlShortener->get_short_url(),
            'student' => $student_full_name,
            'parent' => $parent_full_name
        ]);

        return $sms_text;
    }

    // ------------------------------------------------------------------------
    /**
     * @param \Nazarsanji_ersal_person_vaziat_model $waitingPerson
     * @param \Person_model $person
     * @param \Url_shortener_model $urlShortener
     * @return string
     */
    protected function getSendToPersonnelSmsText($waitingPerson, $person, $urlShortener)
    {
        $person_full_name = Person_model::GET_FULL_NAME($person);

        $sms_text = Sms_template_model::COMPILE($waitingPerson->sms_text, [
            'link' => $urlShortener->get_short_url(),
            'person' => $person_full_name
        ]);
        
        return $sms_text;
    }

    // ------------------------------------------------------------------------
    /**
     * @param \Nazarsanji_ersal_person_vaziat_model $waitingPerson
     * @param \Person_model $person
     * @param \Url_shortener_model $urlShortener
     * @return string
     */
    protected function getSendToStudentsSmsText($waitingPerson, $person, $urlShortener)
    {
        $person_full_name = Person_model::GET_FULL_NAME($person);

        $sms_text = Sms_template_model::COMPILE($waitingPerson->sms_text, [
            'link' => $urlShortener->get_short_url(),
            'person' => $person_full_name
        ]);

        return $sms_text;
    }

    // ------------------------------------------------------------------------
}
