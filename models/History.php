<?php

declare(strict_types=1);

namespace app\models;

use app\enums\HistoryEventType;
use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%history}}".
 *
 * @property int $id
 * @property string $ins_ts
 * @property int $customer_id
 * @property string $event
 * @property string $object
 * @property int $object_id
 * @property string $message
 * @property string $detail
 * @property int $user_id
 *
 * @property-read string $eventText
 * @property-read HistoryEventType|null $eventType
 *
 * @property-read Customer $customer
 * @property-read User $user
 * @property-read Task|null $task
 * @property-read Sms|null $sms
 * @property-read Call|null $call
 * @property-read Fax|null $fax
 */
class History extends ActiveRecord
{
    /** Cached decoded detail JSON. */
    private ?object $decodedDetail = null;

    const EVENT_CREATED_TASK = 'created_task';
    const EVENT_UPDATED_TASK = 'updated_task';
    const EVENT_COMPLETED_TASK = 'completed_task';

    const EVENT_INCOMING_SMS = 'incoming_sms';
    const EVENT_OUTGOING_SMS = 'outgoing_sms';

    const EVENT_INCOMING_CALL = 'incoming_call';
    const EVENT_OUTGOING_CALL = 'outgoing_call';

    const EVENT_INCOMING_FAX = 'incoming_fax';
    const EVENT_OUTGOING_FAX = 'outgoing_fax';

    const EVENT_CUSTOMER_CHANGE_TYPE = 'customer_change_type';
    const EVENT_CUSTOMER_CHANGE_QUALITY = 'customer_change_quality';

    public static function tableName(): string
    {
        return '{{%history}}';
    }

    public function rules(): array
    {
        return [
            [['ins_ts'], 'safe'],
            [['customer_id', 'object_id', 'user_id'], 'integer'],
            [['event'], 'required'],
            [['message', 'detail'], 'string'],
            [['event', 'object'], 'string', 'max' => 255],
            [['customer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Customer::class, 'targetAttribute' => ['customer_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'ins_ts' => Yii::t('app', 'Ins Ts'),
            'customer_id' => Yii::t('app', 'Customer ID'),
            'event' => Yii::t('app', 'Event'),
            'object' => Yii::t('app', 'Object'),
            'object_id' => Yii::t('app', 'Object ID'),
            'message' => Yii::t('app', 'Message'),
            'detail' => Yii::t('app', 'Detail'),
            'user_id' => Yii::t('app', 'User ID'),
        ];
    }

    // Relations

    public function getCustomer(): ActiveQuery
    {
        return $this->hasOne(Customer::class, ['id' => 'customer_id']);
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getCall(): ActiveQuery
    {
        return $this->hasOne(Call::class, ['id' => 'object_id']);
    }

    public function getSms(): ActiveQuery
    {
        return $this->hasOne(Sms::class, ['id' => 'object_id']);
    }

    public function getTask(): ActiveQuery
    {
        return $this->hasOne(Task::class, ['id' => 'object_id']);
    }

    public function getFax(): ActiveQuery
    {
        return $this->hasOne(Fax::class, ['id' => 'object_id']);
    }

    // Event type helpers

    public function getEventType(): ?HistoryEventType
    {
        return HistoryEventType::tryFrom($this->event);
    }

    public static function getEventTexts(): array
    {
        return HistoryEventType::labels();
    }

    public static function getEventTextByEvent(string $event): string
    {
        $type = HistoryEventType::tryFrom($event);
        return $type?->label() ?? $event;
    }

    public function getEventText(): string
    {
        return static::getEventTextByEvent($this->event);
    }

    // Detail JSON helpers

    private function getDecodedDetail(): ?object
    {
        if ($this->decodedDetail === null && $this->detail !== null && $this->detail !== '') {
            $this->decodedDetail = json_decode($this->detail);
        }
        return $this->decodedDetail;
    }

    public function getDetailChangedAttribute(string $attribute): mixed
    {
        return $this->getDecodedDetail()?->changedAttributes?->{$attribute} ?? null;
    }

    public function getDetailOldValue(string $attribute): mixed
    {
        return $this->getDetailChangedAttribute($attribute)?->old ?? null;
    }

    public function getDetailNewValue(string $attribute): mixed
    {
        return $this->getDetailChangedAttribute($attribute)?->new ?? null;
    }

    public function getDetailData(string $attribute): mixed
    {
        return $this->getDecodedDetail()?->data?->{$attribute} ?? null;
    }

    public function afterFind(): void
    {
        parent::afterFind();
        $this->decodedDetail = null;
    }
}
