// SPDX-License-Identifier: MIT
pragma solidity ^0.8.20;

contract MitraRegistration {
    address public owner;
    bool public registrationOpen;

    struct Mitra {
        string namaPerusahaan;
        string linkWebsite;
        uint256 timestamp;
    }

    mapping(address => Mitra) public mitraData;
    address[] public mitraList;

    event MitraRegistered(address indexed mitra, string namaPerusahaan, string linkWebsite);
    event RegistrationStatusChanged(bool isOpen);

    modifier onlyOwner() {
        require(msg.sender == owner, "Hanya admin yang boleh");
        _;
    }

    constructor() {
        owner = msg.sender;
        registrationOpen = true;
    }

    function setRegistrationOpen(bool _isOpen) public onlyOwner {
        registrationOpen = _isOpen;
        emit RegistrationStatusChanged(_isOpen);
    }

    function daftarMitra(string calldata _namaPerusahaan, string calldata _linkWebsite) public {
        require(registrationOpen, "Pendaftaran ditutup");
        require(mitraData[msg.sender].timestamp == 0, "Wallet ini sudah terdaftar");
        require(bytes(_namaPerusahaan).length > 0, "Nama perusahaan tidak boleh kosong");
        require(bytes(_linkWebsite).length > 0, "Link website tidak boleh kosong");

        mitraData[msg.sender] = Mitra({
            namaPerusahaan: _namaPerusahaan,
            linkWebsite: _linkWebsite,
            timestamp: block.timestamp
        });
        mitraList.push(msg.sender);

        emit MitraRegistered(msg.sender, _namaPerusahaan, _linkWebsite);
    }

    function getMitraCount() public view returns (uint256) {
        return mitraList.length;
    }

    function getMitraInfo(address _mitra) public view returns (string memory namaPerusahaan, string memory linkWebsite, uint256 timestamp) {
        Mitra storage m = mitraData[_mitra];
        return (m.namaPerusahaan, m.linkWebsite, m.timestamp);
    }

    function getAllMitra() public view returns (address[] memory) {
        return mitraList;
    }
}
