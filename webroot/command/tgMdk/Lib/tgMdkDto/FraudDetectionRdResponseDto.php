<?php
/**
 * 不正検知ReD詳細結果応答Dtoクラス<br>
 *
 * @author Veritrans, Inc.
 *
 */
class FraudDetectionRdResponseDto
{

    /**
     * reqId<br>
     */
    private $reqId;

    /**
     * ordId<br>
     */
    private $ordId;

    /**
     * statCd<br>
     */
    private $statCd;

    /**
     * rspDt<br>
     */
    private $rspDt;

    /**
     * rspTm<br>
     */
    private $rspTm;

    /**
     * userId<br>
     */
    private $userId;

    /**
     * fraudStatCd<br>
     */
    private $fraudStatCd;

    /**
     * fraudRspCd<br>
     */
    private $fraudRspCd;

    /**
     * fraudUseCd<br>
     */
    private $fraudUseCd;

    /**
     * fraudNeural<br>
     */
    private $fraudNeural;

    /**
     * fraudRcf<br>
     */
    private $fraudRcf;


    /**
     * reqIdを取得する<br>
     * @return string reqId<br>
     */
    public function getReqId() {
        return $this->reqId;
    }

    /**
     * reqIdを設定する<br>
     * @param string $reqId reqId<br>
     */
    public function setReqId($reqId) {
        $this->reqId = $reqId;
    }

    /**
     * ordIdを取得する<br>
     * @return string ordId<br>
     */
    public function getOrdId() {
        return $this->ordId;
    }

    /**
     * ordIdを設定する<br>
     * @param string $ordId ordId<br>
     */
    public function setOrdId($ordId) {
        $this->ordId = $ordId;
    }

    /**
     * statCdを取得する<br>
     * @return string statCd<br>
     */
    public function getStatCd() {
        return $this->statCd;
    }

    /**
     * statCdを設定する<br>
     * @param string $statCd statCd<br>
     */
    public function setStatCd($statCd) {
        $this->statCd = $statCd;
    }

    /**
     * rspDtを取得する<br>
     * @return string rspDt<br>
     */
    public function getRspDt() {
        return $this->rspDt;
    }

    /**
     * rspDtを設定する<br>
     * @param string $rspDt rspDt<br>
     */
    public function setRspDt($rspDt) {
        $this->rspDt = $rspDt;
    }

    /**
     * rspTmを取得する<br>
     * @return string rspTm<br>
     */
    public function getRspTm() {
        return $this->rspTm;
    }

    /**
     * rspTmを設定する<br>
     * @param string $rspTm rspTm<br>
     */
    public function setRspTm($rspTm) {
        $this->rspTm = $rspTm;
    }

    /**
     * userIdを取得する<br>
     * @return string userId<br>
     */
    public function getUserId() {
        return $this->userId;
    }

    /**
     * userIdを設定する<br>
     * @param string $userId userId<br>
     */
    public function setUserId($userId) {
        $this->userId = $userId;
    }

    /**
     * fraudStatCdを取得する<br>
     * @return string fraudStatCd<br>
     */
    public function getFraudStatCd() {
        return $this->fraudStatCd;
    }

    /**
     * fraudStatCdを設定する<br>
     * @param string $fraudStatCd fraudStatCd<br>
     */
    public function setFraudStatCd($fraudStatCd) {
        $this->fraudStatCd = $fraudStatCd;
    }

    /**
     * fraudRspCdを取得する<br>
     * @return string fraudRspCd<br>
     */
    public function getFraudRspCd() {
        return $this->fraudRspCd;
    }

    /**
     * fraudRspCdを設定する<br>
     * @param string $fraudRspCd fraudRspCd<br>
     */
    public function setFraudRspCd($fraudRspCd) {
        $this->fraudRspCd = $fraudRspCd;
    }

    /**
     * fraudUseCdを取得する<br>
     * @return string fraudUseCd<br>
     */
    public function getFraudUseCd() {
        return $this->fraudUseCd;
    }

    /**
     * fraudUseCdを設定する<br>
     * @param string $fraudUseCd fraudUseCd<br>
     */
    public function setFraudUseCd($fraudUseCd) {
        $this->fraudUseCd = $fraudUseCd;
    }

    /**
     * fraudNeuralを取得する<br>
     * @return string fraudNeural<br>
     */
    public function getFraudNeural() {
        return $this->fraudNeural;
    }

    /**
     * fraudNeuralを設定する<br>
     * @param string $fraudNeural fraudNeural<br>
     */
    public function setFraudNeural($fraudNeural) {
        $this->fraudNeural = $fraudNeural;
    }

    /**
     * fraudRcfを取得する<br>
     * @return string fraudRcf<br>
     */
    public function getFraudRcf() {
        return $this->fraudRcf;
    }

    /**
     * fraudRcfを設定する<br>
     * @param string $fraudRcf fraudRcf<br>
     */
    public function setFraudRcf($fraudRcf) {
        $this->fraudRcf = $fraudRcf;
    }


}
?>