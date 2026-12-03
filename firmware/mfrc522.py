from time import sleep_ms, sleep_us


class MFRC522:
    OK = 0
    NOTAGERR = 1
    ERR = 2

    PICC_REQIDL = 0x26
    PICC_REQALL = 0x52
    PICC_ANTICOLL1 = 0x93
    PICC_ANTICOLL2 = 0x95
    PICC_ANTICOLL3 = 0x97

    PCD_IDLE = 0x00
    PCD_AUTHENT = 0x0E
    PCD_RECEIVE = 0x08
    PCD_TRANSMIT = 0x04
    PCD_TRANSCEIVE = 0x0C
    PCD_RESETPHASE = 0x0F
    PCD_CALCCRC = 0x03

    MI_OK = 0
    MI_NOTAGERR = 1
    MI_ERR = 2

    CommandReg = 0x01
    CommIEnReg = 0x02
    DivlEnReg = 0x03
    CommIrqReg = 0x04
    DivIrqReg = 0x05
    ErrorReg = 0x06
    Status1Reg = 0x07
    Status2Reg = 0x08
    FIFODataReg = 0x09
    FIFOLevelReg = 0x0A
    WaterLevelReg = 0x0B
    ControlReg = 0x0C
    BitFramingReg = 0x0D
    CollReg = 0x0E

    ModeReg = 0x11
    TxControlReg = 0x14
    TxASKReg = 0x15
    RxSelReg = 0x16
    RxThresholdReg = 0x17
    DemodReg = 0x18
    MfTxReg = 0x19
    MfRxReg = 0x1A
    SerialSpeedReg = 0x1F

    CRCResultRegH = 0x21
    CRCResultRegL = 0x22
    ModWidthReg = 0x24
    RFCfgReg = 0x26
    GsNReg = 0x27
    CWGsPReg = 0x28
    ModGsPReg = 0x29
    TModeReg = 0x2A
    TPrescalerReg = 0x2B
    TReloadRegH = 0x2C
    TReloadRegL = 0x2D
    TCounterValueRegH = 0x2E
    TCounterValueRegL = 0x2F

    VersionReg = 0x37

    def __init__(self, spi, cs, rst):
        self.spi = spi
        self.cs = cs
        self.rst = rst

        try:
            self.cs.init(self.cs.OUT, value=1)
        except Exception:
            self.cs.value(1)

        try:
            self.rst.init(self.rst.OUT, value=0)
        except Exception:
            self.rst.value(0)

        self.rst.value(0)
        sleep_ms(50)
        self.rst.value(1)
        sleep_ms(50)

        self.init()

    def _write_reg(self, addr, val):
        self.cs.value(0)
        self.spi.write(bytes((addr << 1 & 0x7E, val & 0xFF)))
        self.cs.value(1)

    def _read_reg(self, addr):
        self.cs.value(0)
        self.spi.write(bytes(((addr << 1 & 0x7E) | 1, 0x00)))
        val = self.spi.read(1)
        self.cs.value(1)
        return val[0]

    def _set_bit_mask(self, reg, mask):
        self._write_reg(reg, self._read_reg(reg) | mask)

    def _clear_bit_mask(self, reg, mask):
        self._write_reg(reg, self._read_reg(reg) & (mask ^ 0xFF))

    def init(self):
        self.reset()
        self._write_reg(self.TModeReg, 0x8D)
        self._write_reg(self.TPrescalerReg, 0x3E)
        self._write_reg(self.TReloadRegL, 30)
        self._write_reg(self.TReloadRegH, 0)
        self._write_reg(self.TxASKReg, 0x40)
        self._write_reg(self.ModeReg, 0x3D)
        self._antenna_on()

    def reset(self):
        self._write_reg(self.CommandReg, self.PCD_RESETPHASE)

    def _antenna_on(self):
        if not self._read_reg(self.TxControlReg) & 0x03:
            self._set_bit_mask(self.TxControlReg, 0x03)

    def version(self):
        return self._read_reg(self.VersionReg)

    def _transceive(self, cmd):
        self._write_reg(self.CommandReg, self.PCD_IDLE)
        self._write_reg(self.CommIrqReg, 0x7F)
        self._write_reg(self.FIFOLevelReg, 0x80)

        for byte in cmd:
            self._write_reg(self.FIFODataReg, byte)

        self._write_reg(self.CommandReg, self.PCD_TRANSCEIVE)
        self._set_bit_mask(self.BitFramingReg, 0x80)

        i = 2000
        while True:
            irq = self._read_reg(self.CommIrqReg)
            if irq & 0x30:
                break
            if irq & 0x01:
                return self.MI_NOTAGERR, []
            i -= 1
            if i == 0:
                return self.MI_ERR, []

        if self._read_reg(self.ErrorReg) & 0x1B:
            return self.MI_ERR, []

        length = self._read_reg(self.FIFOLevelReg)
        data = []
        for _ in range(length):
            data.append(self._read_reg(self.FIFODataReg))

        return self.MI_OK, data

    def _request(self, mode):
        self._write_reg(self.BitFramingReg, 0x07)
        status, _ = self._transceive([mode])
        return status

    def _anticoll(self):
        self._write_reg(self.BitFramingReg, 0x00)
        status, data = self._transceive([self.PICC_ANTICOLL1])

        if status != self.MI_OK:
            return None

        if len(data) < 5:
            return None

        if data[0] != (data[1] ^ data[2] ^ data[3] ^ data[4]):
            return None

        return data[0:4]

    def read_uid(self):
        self._clear_bit_mask(self.Status2Reg, 0x08)
        self._write_reg(self.CommandReg, self.PCD_IDLE)

        if self._request(self.PICC_REQIDL) != self.MI_OK:
            return None

        uid = self._anticoll()
        if uid is None:
            return None

        return uid

    def stop_crypto1(self):
        self._clear_bit_mask(self.Status2Reg, 0x08)