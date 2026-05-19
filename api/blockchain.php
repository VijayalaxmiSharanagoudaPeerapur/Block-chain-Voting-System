<?php
session_start();

class Blockchain {
    private $chain_file = '../data/blockchain.json';
    private $students_file = '../data/students.json';
    private $settings_file = '../data/settings.json';

    public function __construct() {
        if (!file_exists($this->chain_file)) {
            $this->createGenesisBlock();
        }
    }

    private function createGenesisBlock() {
        $genesis = [
            [
                "index" => 0,
                "timestamp" => date("c"),
                "student_usn" => "SYSTEM",
                "candidate" => "Genesis Block",
                "previous_hash" => "0",
                "hash" => hash('sha256', "0Genesis BlockSYSTEM0")
            ]
        ];
        file_put_contents($this->chain_file, json_encode($genesis, JSON_PRETTY_PRINT));
    }

    public function getChain() {
        return json_decode(file_get_contents($this->chain_file), true);
    }

    private function getLatestBlock() {
        $chain = $this->getChain();
        return end($chain);
    }

    public function addVote($usn, $candidateName) {
        $chain = $this->getChain();
        $latestBlock = end($chain);
        
        $newIndex = $latestBlock['index'] + 1;
        $timestamp = date("c");
        $previousHash = $latestBlock['hash'];
        
        // Data to hash
        $dataToHash = $newIndex . $timestamp . $usn . $candidateName . $previousHash;
        $hash = hash('sha256', $dataToHash);
        
        $newBlock = [
            "index" => $newIndex,
            "timestamp" => $timestamp,
            "student_usn" => $usn,
            "candidate" => $candidateName,
            "previous_hash" => $previousHash,
            "hash" => $hash
        ];
        
        $chain[] = $newBlock;
        file_put_contents($this->chain_file, json_encode($chain, JSON_PRETTY_PRINT));
        
        // Mark student as voted
        $this->markStudentVoted($usn);
        return true;
    }

    private function markStudentVoted($usn) {
        $students = json_decode(file_get_contents($this->students_file), true);
        foreach ($students as &$student) {
            if ($student['usn'] === $usn) {
                $student['voted'] = true;
                break;
            }
        }
        file_put_contents($this->students_file, json_encode($students, JSON_PRETTY_PRINT));
    }
}
?>
