<?php
// blockchain.php

class VoteBlock {
    public $index;
    public $timestamp;
    public $voteData;
    public $previousHash;
    public $hash;

    public function __construct($index, $timestamp, $voteData, $previousHash = '') {
        $this->index = $index;
        $this->timestamp = $timestamp;
        $this->voteData = $voteData;
        $this->previousHash = $previousHash;
        $this->hash = $this->calculateHash();
    }

    public function calculateHash() {
        return hash('sha256', $this->index . $this->timestamp . json_encode($this->voteData) . $this->previousHash);
    }
}

class VotingBlockchain {
    public $chain = [];
    private $dataFile = 'blockchain.json';

    public function __construct() {
        // Load the blockchain from the file if it exists
        if (file_exists($this->dataFile)) {
            $data = json_decode(file_get_contents($this->dataFile), true);
            foreach ($data as $blockData) {
                $block = new VoteBlock($blockData['index'], $blockData['timestamp'], $blockData['voteData'], $blockData['previousHash']);
                $block->hash = $blockData['hash']; // Keep the exact hash it was saved with
                $this->chain[] = $block;
            }
        } else {
            // If no file exists, start the election with a Genesis Block
            $genesis = new VoteBlock(0, date('Y-m-d H:i:s'), "Genesis Block - Election Started", "0");
            $this->chain[] = $genesis;
            $this->saveChain();
        }
    }

    public function getLatestBlock() {
        return $this->chain[count($this->chain) - 1];
    }

    public function addVote($voteData) {
        $latestBlock = $this->getLatestBlock();
        $newBlock = new VoteBlock(count($this->chain), date('Y-m-d H:i:s'), $voteData, $latestBlock->hash);
        $this->chain[] = $newBlock;
        $this->saveChain();
    }

    public function isChainValid() {
        for ($i = 1; $i < count($this->chain); $i++) {
            $currentBlock = $this->chain[$i];
            $previousBlock = $this->chain[$i - 1];

            // Check if data inside the block was altered
            if ($currentBlock->hash !== $currentBlock->calculateHash()) return false;
            // Check if the link to the previous block is broken
            if ($currentBlock->previousHash !== $previousBlock->hash) return false;
        }
        return true;
    }

    private function saveChain() {
        file_put_contents($this->dataFile, json_encode($this->chain, JSON_PRETTY_PRINT));
    }
}
?>