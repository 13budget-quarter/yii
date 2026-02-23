<?php

declare(strict_types=1);

namespace app\models\search;

use app\models\History;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * HistorySearch represents the model behind the search form about `app\models\History`.
 */
class HistorySearch extends History
{
    public ?int $customer_id_filter = null;
    public ?string $event_filter = null;
    public ?string $object_filter = null;

    public function rules(): array
    {
        return [
            [['customer_id_filter'], 'integer'],
            [['event_filter', 'object_filter'], 'string', 'max' => 255],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied.
     *
     * @param array<string, mixed> $params
     */
    public function search(array $params): ActiveDataProvider
    {
        $query = History::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 50,
            ],
        ]);

        $dataProvider->setSort([
            'defaultOrder' => [
                'ins_ts' => SORT_DESC,
                'id' => SORT_DESC,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        $query->addSelect('{{%history}}.*');

        $query->with([
            'customer',
            'user',
            'sms',
            'task',
            'call',
            'fax',
        ]);

        $query->andFilterWhere(['{{%history}}.customer_id' => $this->customer_id_filter]);
        $query->andFilterWhere(['{{%history}}.event' => $this->event_filter]);
        $query->andFilterWhere(['{{%history}}.object' => $this->object_filter]);

        return $dataProvider;
    }
}
