<?php
    class Route {
        private ?string $category;
        private string $dep;
        private string $arr;
        private ?string $timeRestriction;
        private ?string $remarks;
        private string $route;

        public function __construct(
                string $dep,string $arr,
                string $route,
                ?string $timeRestriction = null,
                ?string $remarks = null,
                ?string $category = null) {
            $this->category = $category;
            $this->dep = $dep;
            $this->arr = $arr;
            $this->timeRestriction = $timeRestriction;
            $this->remarks = $remarks;
            $this->route = $route;
        }
    }
?>