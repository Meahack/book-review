<?php

namespace App\Models;

use GuzzleHttp\Psr7\Query;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as queryBuilder;


class Book extends Model
{
    use HasFactory;
    public function reviews () {
         return $this->hasMany(Review::class);
    }



    public function scopeTitle(Builder $query, string $title): Builder {
            return $query->where('title', 'LIKE', '%' . $title . '%');
         }


public function scopewithReviewsCount(Builder $query, $from=null, $to=null):Builder|queryBuilder {
    return $query->withcount([
        'reviews'=>fn(Builder $q)=>$this->dateRangeFilter($q, $from, $to)
    ]);
}


public function scopewithAvgRating(Builder $query, $from=null, $to=null):Builder|queryBuilder {
    return $query->withAvg([
                'reviews'=>fn(Builder $q)=>$this->dateRangeFilter($q, $from, $to)
            ],'rating');
}


         public function scopePopular(Builder $query, $from=null, $to=null):Builder|queryBuilder {
            return $query->withReviewsCount ()
            ->orderBy('reviews_count', 'desc');
         }



         public function scopeHighestRated(Builder $query, $from=null, $to=null): Builder|queryBuilder{
            return $query->withAvgRating ()
            ->orderBy('reviews_avg_rating', 'desc');
         }



public function scopeminReviews (Builder $query, int $minReviews):Builder|queryBuilder{
    return $query->having('reviews_count', '>=', $minReviews);
}




         private function dateRangeFilter(Builder $query, $from=null, $to=null)
         {
                    if($from && !$to){
                    $query->where('created_at', '>=', $from);
                }
                elseif (!$from && $to){
                    $query->where('created_at', '<=', $to);
                }
                elseif($from && $to){
                    $query->whereBetween('created_at',[$from, $to]);
                }
         }



         public function scopepopularlastmonth(Builder $query):Builder|queryBuilder{
            return $query->popular(now()->submonth(),now())
            ->highestRated(now()->submonth(),now())
            ->minReviews(2);
         }

       public function scopepopular6lastmonth(Builder $query):Builder|queryBuilder{
            return $query->popular(now()->submonth(6),now())
            ->highestRated(now()->submonth(6),now())
            ->minReviews(5);
         }




          public function scopeHighestRatedlastmonth(Builder $query):Builder|queryBuilder{
            return $query->HighestRated(now()->submonth(),now())
            ->popular(now()->submonth(),now())
            ->minReviews(2);
         }

            public function scopeHighestRatedlast6months(Builder $query):Builder|queryBuilder{
            return $query->HighestRated(now()->submonth(6),now())
            ->popular(now()->submonth(6),now())
            ->minReviews(5);
         }



protected static function booted()
{
    static::updated(fn (Book $book)=>cache()
    ->forget('book:' . $book->id));

    static::deleted(fn (Book $book)=>cache()
    ->forget('book:' . $book->id));
}
}

