<?php

namespace Crater\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Silber\Bouncer\BouncerFacade;

class Controller extends BaseController
{
    use AuthorizesRequests;
    use DispatchesJobs;
    use ValidatesRequests;

    /**
     * Authorize an ability with Bouncer scoped to the given company.
     *
     * Routes that resolve the company from the route (a model or hash) rather
     * than the `company` header must scope Bouncer explicitly, otherwise
     * company-scoped abilities are denied.
     *
     * @param  string  $ability
     * @param  mixed  $arguments
     * @param  int  $companyId
     * @return \Illuminate\Auth\Access\Response
     */
    protected function authorizeForCompany($ability, $arguments, $companyId)
    {
        BouncerFacade::scope()->to($companyId);

        return $this->authorize($ability, $arguments);
    }
}
