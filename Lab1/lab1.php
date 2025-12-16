<?php

class Patient {
    public int $id;
    public string $name;
    private array $medicalHistory = [];
    public array $treatmentHistory = [];
    private Doctor $doctor;

    public function __construct(int $id, string $name){
        $this->id = $id;
        $this->name = $name;

    }

    public function addDiagnosis(string $diagnosis) : void{
        $this->medicalHistory[] = $diagnosis;
    }

    public function assignDoctor(Doctor $doctor) : void{
        $this->doctor = $doctor;
    }
    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }
    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return array
     */
    public function getMedicalHistory(): array
    {
        return $this->medicalHistory;
    }

    public function hasDoctor(): bool{
        return !empty($this->doctor);
    }

}

enum Specialization : string {
    case FAMILY_MEDICINE = "Family Medicine";
    case CARDIOLOGY = "Cardiology";
    case NEUROLOGY = "Neurology";
    case RADIOLOGY = "Radiology";

}

abstract class Doctor {
    protected string $id;
    public string $name;
    protected Specialization $specialization;
    protected int $yearsOfExperience;

    protected array $patients = [];

    public function __construct(string $id,string $name, int $yearsOfExperience, Specialization $specialization) {
        $this->id = $id;
        $this->name = $name;
        $this->yearsOfExperience = $yearsOfExperience;
        $this->specialization = $specialization;
    }

    public function addPatient(Patient $patient) : void{
        $this->patients[$patient->getId()] = $patient;
    }

    public function getDoctorWithMostExperiences(array $doctors) : Doctor {
        $mostExperienceDoctor = null;
        $maxExperience = 0;
        foreach ($doctors as $doctor) {
            if ($doctor->yearsOfExperience > $maxExperience) {
                $maxExperience = $doctor->yearsOfExperience;
                $mostExperienceDoctor = $doctor;
            }
        }

        return $mostExperienceDoctor;

    }

    /**
     * @return Specialization
     */
    public function getSpecialization(): Specialization
    {
        return $this->specialization;
    }

    abstract public function printPatients() : void;

    public function deletePatient(Patient $patient) : void{
        unset($this->patients[$patient->getId()]);
    }


}

trait Treatable {
    public function diagnose(Patient $patient, string $diagnosis) : void{
        $patient -> addDiagnosis($diagnosis);
    }

}

class FamilyDoctor extends Doctor {
    use Treatable;

    public function __construct(string $id, string $name, int $yearsOfExperience) {
        parent::__construct($id, $name,  $yearsOfExperience, Specialization::FAMILY_MEDICINE,);

    }

    public function printPatients(): void
    {
        foreach ($this->patients as $patient){
            echo "The patient is " . $patient->getName() . PHP_EOL;
        }
    }

    public function refer(Patient $patient, array $doctors, Specialization $CARDIOLOGY) : Doctor
    {
        if ($patient->hasDoctor()){
            echo "The patient already has a doctor." . PHP_EOL;
        }
        $doctors_cardiology = array_filter($doctors, fn(Doctor $doctor) => $doctor->getSpecialization() === $CARDIOLOGY);
        $experiencedDoctor = $this->getDoctorWithMostExperiences($doctors_cardiology);
        $patient->assignDoctor($experiencedDoctor);

        return $experiencedDoctor;
    }
}

class Specialist extends Doctor {
    public function __construct(string $id, string $name, int $yearsOfExperience, Specialization $specialization)
    {
        parent::__construct($id, $name, $yearsOfExperience, $specialization);
    }

    public function printPatients(): void
    {
        // TODO: Implement printPatients() method.
        foreach ($this->patients as $patient){
            echo "The patient for specialist is " . $patient->getName() . PHP_EOL;
        }
    }

    public function treatPatient(Patient $patient, string $record) : void{
            $patient->treatmentHistory[] = $record;
            $this->deletePatient($patient);
    }
}

// Create patients
$john = new Patient(1, "John Doe");
$jane = new Patient(2, "Jane Smith");

// Create doctors
$familyDoctor = new FamilyDoctor("D001", "Dr. Brown", 12);
$cardiologist1 = new Specialist("D002", "Dr. Heart", 8, Specialization::CARDIOLOGY);
$cardiologist2 = new Specialist("D003", "Dr. Pulse", 15, Specialization::CARDIOLOGY);
$neurologist = new Specialist("D004", "Dr. Brain", 10, Specialization::NEUROLOGY);

// Add patient to family doctor
$familyDoctor->addPatient($john);
$familyDoctor->diagnose($john, 'High blood pressure');
// Print before referral
$familyDoctor->printPatients();

// Refer John to cardiologist (most experienced one)
$treatingDoctor = $familyDoctor->refer($john, [$cardiologist1, $cardiologist2, $neurologist], Specialization::CARDIOLOGY);
echo "Referred patient with id $john->id to doctor $treatingDoctor->name\n";

// Refer the same patient again (should return that patient is already referred)
$treatingDoctor = $familyDoctor->refer($john, [$cardiologist1, $cardiologist2, $neurologist], Specialization::CARDIOLOGY);

$treatingDoctor->printPatients();

if ($treatingDoctor instanceof Specialist) {
    $treatingDoctor->treatPatient($john, 'Beta-blockers');
}

// Print specialists’ patients after referral
$treatingDoctor->printPatients();

// Show John’s medical history
echo "\nMedical history of {$john->name}:\n";
foreach ($john->getMedicalHistory() as $record) {
    echo "- $record\n";
}


