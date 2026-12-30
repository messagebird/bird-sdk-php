<?php

namespace MessageBird\Wire\Normalizer;

use MessageBird\Wire\Runtime\Normalizer\CheckArray;
use MessageBird\Wire\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    protected $normalizers = [

        \MessageBird\Wire\Model\ErrorDetail::class => \MessageBird\Wire\Normalizer\ErrorDetailNormalizer::class,

        \MessageBird\Wire\Model\NextAction::class => \MessageBird\Wire\Normalizer\NextActionNormalizer::class,

        \MessageBird\Wire\Model\RateLimitErrorContext::class => \MessageBird\Wire\Normalizer\RateLimitErrorContextNormalizer::class,

        \MessageBird\Wire\Model\QuotaErrorContext::class => \MessageBird\Wire\Normalizer\QuotaErrorContextNormalizer::class,

        \MessageBird\Wire\Model\IncompletePeriodErrorContext::class => \MessageBird\Wire\Normalizer\IncompletePeriodErrorContextNormalizer::class,

        \MessageBird\Wire\Model\ErrorBody::class => \MessageBird\Wire\Normalizer\ErrorBodyNormalizer::class,

        \MessageBird\Wire\Model\Error::class => \MessageBird\Wire\Normalizer\ErrorNormalizer::class,

        \MessageBird\Wire\Model\BulkRowError::class => \MessageBird\Wire\Normalizer\BulkRowErrorNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceNotificationEmails::class => \MessageBird\Wire\Normalizer\WorkspaceNotificationEmailsNormalizer::class,

        \MessageBird\Wire\Model\Workspace::class => \MessageBird\Wire\Normalizer\WorkspaceNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceRateLimitAttribution::class => \MessageBird\Wire\Normalizer\WorkspaceRateLimitAttributionNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceRateLimitUsage::class => \MessageBird\Wire\Normalizer\WorkspaceRateLimitUsageNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceRateLimit::class => \MessageBird\Wire\Normalizer\WorkspaceRateLimitNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceRateLimitWorkspaceLimit::class => \MessageBird\Wire\Normalizer\WorkspaceRateLimitWorkspaceLimitNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceRateLimitList::class => \MessageBird\Wire\Normalizer\WorkspaceRateLimitListNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceQuotaUsage::class => \MessageBird\Wire\Normalizer\WorkspaceQuotaUsageNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceQuota::class => \MessageBird\Wire\Normalizer\WorkspaceQuotaNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceQuotaWorkspaceLimit::class => \MessageBird\Wire\Normalizer\WorkspaceQuotaWorkspaceLimitNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceQuotaList::class => \MessageBird\Wire\Normalizer\WorkspaceQuotaListNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsSummaryPeriod::class => \MessageBird\Wire\Normalizer\EmailStatsSummaryPeriodNormalizer::class,

        \MessageBird\Wire\Model\EmailBounceStatsWithRates::class => \MessageBird\Wire\Normalizer\EmailBounceStatsWithRatesNormalizer::class,

        \MessageBird\Wire\Model\EmailDeliveryStats::class => \MessageBird\Wire\Normalizer\EmailDeliveryStatsNormalizer::class,

        \MessageBird\Wire\Model\EmailDeliveryStatsBounces::class => \MessageBird\Wire\Normalizer\EmailDeliveryStatsBouncesNormalizer::class,

        \MessageBird\Wire\Model\EmailEngagementStats::class => \MessageBird\Wire\Normalizer\EmailEngagementStatsNormalizer::class,

        \MessageBird\Wire\Model\EmailLatencyQuantiles::class => \MessageBird\Wire\Normalizer\EmailLatencyQuantilesNormalizer::class,

        \MessageBird\Wire\Model\EmailLatencyStats::class => \MessageBird\Wire\Normalizer\EmailLatencyStatsNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsComparisonDelta::class => \MessageBird\Wire\Normalizer\EmailStatsComparisonDeltaNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsComparison::class => \MessageBird\Wire\Normalizer\EmailStatsComparisonNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsComparisonDelivery::class => \MessageBird\Wire\Normalizer\EmailStatsComparisonDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsComparisonEngagement::class => \MessageBird\Wire\Normalizer\EmailStatsComparisonEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsComparisonLatency::class => \MessageBird\Wire\Normalizer\EmailStatsComparisonLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsSummary::class => \MessageBird\Wire\Normalizer\EmailStatsSummaryNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsSummaryDelivery::class => \MessageBird\Wire\Normalizer\EmailStatsSummaryDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsSummaryEngagement::class => \MessageBird\Wire\Normalizer\EmailStatsSummaryEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsSummaryLatency::class => \MessageBird\Wire\Normalizer\EmailStatsSummaryLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsSummaryComparison::class => \MessageBird\Wire\Normalizer\EmailStatsSummaryComparisonNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsPoint::class => \MessageBird\Wire\Normalizer\EmailStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsPointDelivery::class => \MessageBird\Wire\Normalizer\EmailStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsPointLatency::class => \MessageBird\Wire\Normalizer\EmailStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsPeriod::class => \MessageBird\Wire\Normalizer\EmailStatsPeriodNormalizer::class,

        \MessageBird\Wire\Model\EmailSendingIpDeliveryStats::class => \MessageBird\Wire\Normalizer\EmailSendingIpDeliveryStatsNormalizer::class,

        \MessageBird\Wire\Model\EmailSendingIpDeliveryStatsBounces::class => \MessageBird\Wire\Normalizer\EmailSendingIpDeliveryStatsBouncesNormalizer::class,

        \MessageBird\Wire\Model\EmailDeliveryLatencyStats::class => \MessageBird\Wire\Normalizer\EmailDeliveryLatencyStatsNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsSeriesPoint::class => \MessageBird\Wire\Normalizer\EmailStatsSeriesPointNormalizer::class,

        \MessageBird\Wire\Model\EmailTagStatsPoint::class => \MessageBird\Wire\Normalizer\EmailTagStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailTagStatsPointDelivery::class => \MessageBird\Wire\Normalizer\EmailTagStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailTagStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailTagStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailTagStatsPointLatency::class => \MessageBird\Wire\Normalizer\EmailTagStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsTagsResponse::class => \MessageBird\Wire\Normalizer\EmailStatsTagsResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxProviderDeliveryStats::class => \MessageBird\Wire\Normalizer\EmailMailboxProviderDeliveryStatsNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxProviderDeliveryStatsBounces::class => \MessageBird\Wire\Normalizer\EmailMailboxProviderDeliveryStatsBouncesNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxProviderStatsPoint::class => \MessageBird\Wire\Normalizer\EmailMailboxProviderStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxProviderStatsPointDelivery::class => \MessageBird\Wire\Normalizer\EmailMailboxProviderStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxProviderStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailMailboxProviderStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxProviderStatsPointLatency::class => \MessageBird\Wire\Normalizer\EmailMailboxProviderStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsByMailboxProviderResponse::class => \MessageBird\Wire\Normalizer\EmailStatsByMailboxProviderResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailRecipientDomainStatsPoint::class => \MessageBird\Wire\Normalizer\EmailRecipientDomainStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailRecipientDomainStatsPointDelivery::class => \MessageBird\Wire\Normalizer\EmailRecipientDomainStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailRecipientDomainStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailRecipientDomainStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailRecipientDomainStatsPointLatency::class => \MessageBird\Wire\Normalizer\EmailRecipientDomainStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsByRecipientDomainResponse::class => \MessageBird\Wire\Normalizer\EmailStatsByRecipientDomainResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailBounceStats::class => \MessageBird\Wire\Normalizer\EmailBounceStatsNormalizer::class,

        \MessageBird\Wire\Model\EmailBounceCodeStatsPoint::class => \MessageBird\Wire\Normalizer\EmailBounceCodeStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailBounceCodeStatsPointBounces::class => \MessageBird\Wire\Normalizer\EmailBounceCodeStatsPointBouncesNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsByBounceCodeResponse::class => \MessageBird\Wire\Normalizer\EmailStatsByBounceCodeResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailComplaintTypeStatsPoint::class => \MessageBird\Wire\Normalizer\EmailComplaintTypeStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsByComplaintTypeResponse::class => \MessageBird\Wire\Normalizer\EmailStatsByComplaintTypeResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsSummaryPeriod::class => \MessageBird\Wire\Normalizer\SMSStatsSummaryPeriodNormalizer::class,

        \MessageBird\Wire\Model\SMSDeliveryStats::class => \MessageBird\Wire\Normalizer\SMSDeliveryStatsNormalizer::class,

        \MessageBird\Wire\Model\SMSLatencyQuantiles::class => \MessageBird\Wire\Normalizer\SMSLatencyQuantilesNormalizer::class,

        \MessageBird\Wire\Model\SMSLatencyStats::class => \MessageBird\Wire\Normalizer\SMSLatencyStatsNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsComparisonDelta::class => \MessageBird\Wire\Normalizer\SMSStatsComparisonDeltaNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsComparison::class => \MessageBird\Wire\Normalizer\SMSStatsComparisonNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsComparisonDelivery::class => \MessageBird\Wire\Normalizer\SMSStatsComparisonDeliveryNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsComparisonLatency::class => \MessageBird\Wire\Normalizer\SMSStatsComparisonLatencyNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsSummary::class => \MessageBird\Wire\Normalizer\SMSStatsSummaryNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsSummaryDelivery::class => \MessageBird\Wire\Normalizer\SMSStatsSummaryDeliveryNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsSummaryLatency::class => \MessageBird\Wire\Normalizer\SMSStatsSummaryLatencyNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsSummaryComparison::class => \MessageBird\Wire\Normalizer\SMSStatsSummaryComparisonNormalizer::class,

        \MessageBird\Wire\Model\SMSDeliveryCounts::class => \MessageBird\Wire\Normalizer\SMSDeliveryCountsNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsPoint::class => \MessageBird\Wire\Normalizer\SMSStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsPointDelivery::class => \MessageBird\Wire\Normalizer\SMSStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\SMSCountryStatsPoint::class => \MessageBird\Wire\Normalizer\SMSCountryStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSCountryStatsPointDelivery::class => \MessageBird\Wire\Normalizer\SMSCountryStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\SMSCountryStatsPointLatency::class => \MessageBird\Wire\Normalizer\SMSCountryStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsByCountryResponse::class => \MessageBird\Wire\Normalizer\SMSStatsByCountryResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSCarrierStatsPoint::class => \MessageBird\Wire\Normalizer\SMSCarrierStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSCarrierStatsPointDelivery::class => \MessageBird\Wire\Normalizer\SMSCarrierStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\SMSCarrierStatsPointLatency::class => \MessageBird\Wire\Normalizer\SMSCarrierStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsByCarrierResponse::class => \MessageBird\Wire\Normalizer\SMSStatsByCarrierResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSCategoryStatsPoint::class => \MessageBird\Wire\Normalizer\SMSCategoryStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSCategoryStatsPointDelivery::class => \MessageBird\Wire\Normalizer\SMSCategoryStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\SMSCategoryStatsPointLatency::class => \MessageBird\Wire\Normalizer\SMSCategoryStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsByCategoryResponse::class => \MessageBird\Wire\Normalizer\SMSStatsByCategoryResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSContentTypeStatsPoint::class => \MessageBird\Wire\Normalizer\SMSContentTypeStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSContentTypeStatsPointDelivery::class => \MessageBird\Wire\Normalizer\SMSContentTypeStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\SMSContentTypeStatsPointLatency::class => \MessageBird\Wire\Normalizer\SMSContentTypeStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsByContentTypeResponse::class => \MessageBird\Wire\Normalizer\SMSStatsByContentTypeResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSTagStatsPoint::class => \MessageBird\Wire\Normalizer\SMSTagStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSTagStatsPointDelivery::class => \MessageBird\Wire\Normalizer\SMSTagStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\SMSTagStatsPointLatency::class => \MessageBird\Wire\Normalizer\SMSTagStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsByTagResponse::class => \MessageBird\Wire\Normalizer\SMSStatsByTagResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSErrorCodeStatsPoint::class => \MessageBird\Wire\Normalizer\SMSErrorCodeStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSErrorCodeStatsPointDelivery::class => \MessageBird\Wire\Normalizer\SMSErrorCodeStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\SMSErrorCodeStatsPointLatency::class => \MessageBird\Wire\Normalizer\SMSErrorCodeStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsByErrorCodeResponse::class => \MessageBird\Wire\Normalizer\SMSStatsByErrorCodeResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundStatsComparisonDelta::class => \MessageBird\Wire\Normalizer\SMSInboundStatsComparisonDeltaNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundStatsComparison::class => \MessageBird\Wire\Normalizer\SMSInboundStatsComparisonNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundStatsSummaryResponse::class => \MessageBird\Wire\Normalizer\SMSInboundStatsSummaryResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundStatsSummaryResponseComparison::class => \MessageBird\Wire\Normalizer\SMSInboundStatsSummaryResponseComparisonNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundStatsPoint::class => \MessageBird\Wire\Normalizer\SMSInboundStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundCountryStatsPoint::class => \MessageBird\Wire\Normalizer\SMSInboundCountryStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundStatsByCountryResponse::class => \MessageBird\Wire\Normalizer\SMSInboundStatsByCountryResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundContentTypeStatsPoint::class => \MessageBird\Wire\Normalizer\SMSInboundContentTypeStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundStatsByContentTypeResponse::class => \MessageBird\Wire\Normalizer\SMSInboundStatsByContentTypeResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundOperatorStatsPoint::class => \MessageBird\Wire\Normalizer\SMSInboundOperatorStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundStatsByOperatorResponse::class => \MessageBird\Wire\Normalizer\SMSInboundStatsByOperatorResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsSummaryPeriod::class => \MessageBird\Wire\Normalizer\WhatsAppStatsSummaryPeriodNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppDeliveryStats::class => \MessageBird\Wire\Normalizer\WhatsAppDeliveryStatsNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppEngagementStats::class => \MessageBird\Wire\Normalizer\WhatsAppEngagementStatsNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppLatencyQuantiles::class => \MessageBird\Wire\Normalizer\WhatsAppLatencyQuantilesNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppLatencyStats::class => \MessageBird\Wire\Normalizer\WhatsAppLatencyStatsNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsComparisonDelta::class => \MessageBird\Wire\Normalizer\WhatsAppStatsComparisonDeltaNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsComparison::class => \MessageBird\Wire\Normalizer\WhatsAppStatsComparisonNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsComparisonDelivery::class => \MessageBird\Wire\Normalizer\WhatsAppStatsComparisonDeliveryNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsComparisonEngagement::class => \MessageBird\Wire\Normalizer\WhatsAppStatsComparisonEngagementNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsComparisonLatency::class => \MessageBird\Wire\Normalizer\WhatsAppStatsComparisonLatencyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsSummary::class => \MessageBird\Wire\Normalizer\WhatsAppStatsSummaryNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsSummaryDelivery::class => \MessageBird\Wire\Normalizer\WhatsAppStatsSummaryDeliveryNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsSummaryEngagement::class => \MessageBird\Wire\Normalizer\WhatsAppStatsSummaryEngagementNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsSummaryLatency::class => \MessageBird\Wire\Normalizer\WhatsAppStatsSummaryLatencyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsSummaryComparison::class => \MessageBird\Wire\Normalizer\WhatsAppStatsSummaryComparisonNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppDeliveryCounts::class => \MessageBird\Wire\Normalizer\WhatsAppDeliveryCountsNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppEngagementCounts::class => \MessageBird\Wire\Normalizer\WhatsAppEngagementCountsNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsPoint::class => \MessageBird\Wire\Normalizer\WhatsAppStatsPointNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsPointDelivery::class => \MessageBird\Wire\Normalizer\WhatsAppStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsPointEngagement::class => \MessageBird\Wire\Normalizer\WhatsAppStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsPointLatency::class => \MessageBird\Wire\Normalizer\WhatsAppStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateCategoryStatsPoint::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateCategoryStatsPointNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateCategoryStatsPointDelivery::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateCategoryStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateCategoryStatsPointEngagement::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateCategoryStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateCategoryStatsPointLatency::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateCategoryStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsByTemplateCategoryResponse::class => \MessageBird\Wire\Normalizer\WhatsAppStatsByTemplateCategoryResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTagStatsPoint::class => \MessageBird\Wire\Normalizer\WhatsAppTagStatsPointNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTagStatsPointDelivery::class => \MessageBird\Wire\Normalizer\WhatsAppTagStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTagStatsPointEngagement::class => \MessageBird\Wire\Normalizer\WhatsAppTagStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTagStatsPointLatency::class => \MessageBird\Wire\Normalizer\WhatsAppTagStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsByTagResponse::class => \MessageBird\Wire\Normalizer\WhatsAppStatsByTagResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppCountryStatsPoint::class => \MessageBird\Wire\Normalizer\WhatsAppCountryStatsPointNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppCountryStatsPointDelivery::class => \MessageBird\Wire\Normalizer\WhatsAppCountryStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppCountryStatsPointEngagement::class => \MessageBird\Wire\Normalizer\WhatsAppCountryStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppCountryStatsPointLatency::class => \MessageBird\Wire\Normalizer\WhatsAppCountryStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsByCountryResponse::class => \MessageBird\Wire\Normalizer\WhatsAppStatsByCountryResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppErrorCodeStatsPoint::class => \MessageBird\Wire\Normalizer\WhatsAppErrorCodeStatsPointNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsByErrorCodeResponse::class => \MessageBird\Wire\Normalizer\WhatsAppStatsByErrorCodeResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundStatsComparisonDelta::class => \MessageBird\Wire\Normalizer\WhatsAppInboundStatsComparisonDeltaNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundStatsComparison::class => \MessageBird\Wire\Normalizer\WhatsAppInboundStatsComparisonNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundStatsSummaryResponse::class => \MessageBird\Wire\Normalizer\WhatsAppInboundStatsSummaryResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundStatsSummaryResponseComparison::class => \MessageBird\Wire\Normalizer\WhatsAppInboundStatsSummaryResponseComparisonNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundStatsPoint::class => \MessageBird\Wire\Normalizer\WhatsAppInboundStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsSummaryPeriod::class => \MessageBird\Wire\Normalizer\AMBStatsSummaryPeriodNormalizer::class,

        \MessageBird\Wire\Model\AMBOutboundStatsCounts::class => \MessageBird\Wire\Normalizer\AMBOutboundStatsCountsNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsQuantiles::class => \MessageBird\Wire\Normalizer\AMBStatsQuantilesNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsLatency::class => \MessageBird\Wire\Normalizer\AMBStatsLatencyNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsComparisonDelta::class => \MessageBird\Wire\Normalizer\AMBStatsComparisonDeltaNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsComparison::class => \MessageBird\Wire\Normalizer\AMBStatsComparisonNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsSummary::class => \MessageBird\Wire\Normalizer\AMBStatsSummaryNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsPoint::class => \MessageBird\Wire\Normalizer\AMBStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageKindStatsPoint::class => \MessageBird\Wire\Normalizer\AMBMessageKindStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsByMessageKindResponse::class => \MessageBird\Wire\Normalizer\AMBStatsByMessageKindResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBCategoryStatsPoint::class => \MessageBird\Wire\Normalizer\AMBCategoryStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsByCategoryResponse::class => \MessageBird\Wire\Normalizer\AMBStatsByCategoryResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBTagStatsPoint::class => \MessageBird\Wire\Normalizer\AMBTagStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsByTagResponse::class => \MessageBird\Wire\Normalizer\AMBStatsByTagResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBErrorCodeStatsPoint::class => \MessageBird\Wire\Normalizer\AMBErrorCodeStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsByErrorCodeResponse::class => \MessageBird\Wire\Normalizer\AMBStatsByErrorCodeResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundStatsComparisonDelta::class => \MessageBird\Wire\Normalizer\AMBInboundStatsComparisonDeltaNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundStatsComparison::class => \MessageBird\Wire\Normalizer\AMBInboundStatsComparisonNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundStatsSummary::class => \MessageBird\Wire\Normalizer\AMBInboundStatsSummaryNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundStatsPoint::class => \MessageBird\Wire\Normalizer\AMBInboundStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationStatsCounts::class => \MessageBird\Wire\Normalizer\AMBConversationStatsCountsNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationStatsComparisonDelta::class => \MessageBird\Wire\Normalizer\AMBConversationStatsComparisonDeltaNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationStatsComparison::class => \MessageBird\Wire\Normalizer\AMBConversationStatsComparisonNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationStatsSummary::class => \MessageBird\Wire\Normalizer\AMBConversationStatsSummaryNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationStatsPoint::class => \MessageBird\Wire\Normalizer\AMBConversationStatsPointNormalizer::class,

        \MessageBird\Wire\Model\Money::class => \MessageBird\Wire\Normalizer\MoneyNormalizer::class,

        \MessageBird\Wire\Model\OrganizationWorkspaceList::class => \MessageBird\Wire\Normalizer\OrganizationWorkspaceListNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceCreate::class => \MessageBird\Wire\Normalizer\WorkspaceCreateNormalizer::class,

        \MessageBird\Wire\Model\OrganizationWorkspaceUpdate::class => \MessageBird\Wire\Normalizer\OrganizationWorkspaceUpdateNormalizer::class,

        \MessageBird\Wire\Model\OrganizationWorkspaceWhatsAppNumberCreate::class => \MessageBird\Wire\Normalizer\OrganizationWorkspaceWhatsAppNumberCreateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberError::class => \MessageBird\Wire\Normalizer\WhatsAppNumberErrorNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumber::class => \MessageBird\Wire\Normalizer\WhatsAppNumberNormalizer::class,

        \MessageBird\Wire\Model\RealtimePublish::class => \MessageBird\Wire\Normalizer\RealtimePublishNormalizer::class,

        \MessageBird\Wire\Model\RealtimeChannelListItem::class => \MessageBird\Wire\Normalizer\RealtimeChannelListItemNormalizer::class,

        \MessageBird\Wire\Model\RealtimePublishResult::class => \MessageBird\Wire\Normalizer\RealtimePublishResultNormalizer::class,

        \MessageBird\Wire\Model\RealtimeBatchEvent::class => \MessageBird\Wire\Normalizer\RealtimeBatchEventNormalizer::class,

        \MessageBird\Wire\Model\RealtimeBatchPublish::class => \MessageBird\Wire\Normalizer\RealtimeBatchPublishNormalizer::class,

        \MessageBird\Wire\Model\RealtimeBatchPublishResultItem::class => \MessageBird\Wire\Normalizer\RealtimeBatchPublishResultItemNormalizer::class,

        \MessageBird\Wire\Model\RealtimeBatchPublishResult::class => \MessageBird\Wire\Normalizer\RealtimeBatchPublishResultNormalizer::class,

        \MessageBird\Wire\Model\RealtimeChannelsList::class => \MessageBird\Wire\Normalizer\RealtimeChannelsListNormalizer::class,

        \MessageBird\Wire\Model\RealtimeChannelInfo::class => \MessageBird\Wire\Normalizer\RealtimeChannelInfoNormalizer::class,

        \MessageBird\Wire\Model\RealtimeChannelMember::class => \MessageBird\Wire\Normalizer\RealtimeChannelMemberNormalizer::class,

        \MessageBird\Wire\Model\RealtimeChannelMembers::class => \MessageBird\Wire\Normalizer\RealtimeChannelMembersNormalizer::class,

        \MessageBird\Wire\Model\RealtimeMemberPublish::class => \MessageBird\Wire\Normalizer\RealtimeMemberPublishNormalizer::class,

        \MessageBird\Wire\Model\EmailAddress::class => \MessageBird\Wire\Normalizer\EmailAddressNormalizer::class,

        \MessageBird\Wire\Model\Tag::class => \MessageBird\Wire\Normalizer\TagNormalizer::class,

        \MessageBird\Wire\Model\EmailAttachmentRef::class => \MessageBird\Wire\Normalizer\EmailAttachmentRefNormalizer::class,

        \MessageBird\Wire\Model\EmailMessage::class => \MessageBird\Wire\Normalizer\EmailMessageNormalizer::class,

        \MessageBird\Wire\Model\EmailMessageList::class => \MessageBird\Wire\Normalizer\EmailMessageListNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateSend::class => \MessageBird\Wire\Normalizer\EmailTemplateSendNormalizer::class,

        \MessageBird\Wire\Model\EmailAttachment::class => \MessageBird\Wire\Normalizer\EmailAttachmentNormalizer::class,

        \MessageBird\Wire\Model\EmailMessageSendRequest::class => \MessageBird\Wire\Normalizer\EmailMessageSendRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailMessageSendRequestTemplate::class => \MessageBird\Wire\Normalizer\EmailMessageSendRequestTemplateNormalizer::class,

        \MessageBird\Wire\Model\EmailMessageBatchRequest::class => \MessageBird\Wire\Normalizer\EmailMessageBatchRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailMessageBatchItem::class => \MessageBird\Wire\Normalizer\EmailMessageBatchItemNormalizer::class,

        \MessageBird\Wire\Model\EmailMessageBatchResponse::class => \MessageBird\Wire\Normalizer\EmailMessageBatchResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailRecipient::class => \MessageBird\Wire\Normalizer\EmailRecipientNormalizer::class,

        \MessageBird\Wire\Model\EmailRecipientList::class => \MessageBird\Wire\Normalizer\EmailRecipientListNormalizer::class,

        \MessageBird\Wire\Model\EmailEvent::class => \MessageBird\Wire\Normalizer\EmailEventNormalizer::class,

        \MessageBird\Wire\Model\EmailEventList::class => \MessageBird\Wire\Normalizer\EmailEventListNormalizer::class,

        \MessageBird\Wire\Model\EmailMessageContent::class => \MessageBird\Wire\Normalizer\EmailMessageContentNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastAutomaticSeeding::class => \MessageBird\Wire\Normalizer\EmailBroadcastAutomaticSeedingNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastTemplate::class => \MessageBird\Wire\Normalizer\EmailBroadcastTemplateNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastFundingHoldLimit::class => \MessageBird\Wire\Normalizer\EmailBroadcastFundingHoldLimitNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastFundingHoldResolution::class => \MessageBird\Wire\Normalizer\EmailBroadcastFundingHoldResolutionNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastFundingHold::class => \MessageBird\Wire\Normalizer\EmailBroadcastFundingHoldNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastParameterProblem::class => \MessageBird\Wire\Normalizer\EmailBroadcastParameterProblemNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastFailureParameters::class => \MessageBird\Wire\Normalizer\EmailBroadcastFailureParametersNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcast::class => \MessageBird\Wire\Normalizer\EmailBroadcastNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastList::class => \MessageBird\Wire\Normalizer\EmailBroadcastListNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastAutomaticSeedingInput::class => \MessageBird\Wire\Normalizer\EmailBroadcastAutomaticSeedingInputNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastTemplateCreate::class => \MessageBird\Wire\Normalizer\EmailBroadcastTemplateCreateNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastCreateRequest::class => \MessageBird\Wire\Normalizer\EmailBroadcastCreateRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastCreateRequestAutomaticSeeding::class => \MessageBird\Wire\Normalizer\EmailBroadcastCreateRequestAutomaticSeedingNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastLimitResolution::class => \MessageBird\Wire\Normalizer\EmailBroadcastLimitResolutionNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastCountAllowance::class => \MessageBird\Wire\Normalizer\EmailBroadcastCountAllowanceNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastConcurrencyAllowance::class => \MessageBird\Wire\Normalizer\EmailBroadcastConcurrencyAllowanceNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastUpdateRequest::class => \MessageBird\Wire\Normalizer\EmailBroadcastUpdateRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastUpdateRequestAutomaticSeeding::class => \MessageBird\Wire\Normalizer\EmailBroadcastUpdateRequestAutomaticSeedingNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastUpdateRequestTemplate::class => \MessageBird\Wire\Normalizer\EmailBroadcastUpdateRequestTemplateNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastCounts::class => \MessageBird\Wire\Normalizer\EmailBroadcastCountsNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastSendQuota::class => \MessageBird\Wire\Normalizer\EmailBroadcastSendQuotaNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastClickedLink::class => \MessageBird\Wire\Normalizer\EmailBroadcastClickedLinkNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastClickedLinkList::class => \MessageBird\Wire\Normalizer\EmailBroadcastClickedLinkListNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastInputOverridesTemplate::class => \MessageBird\Wire\Normalizer\EmailBroadcastInputOverridesTemplateNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastValidationRequest::class => \MessageBird\Wire\Normalizer\EmailBroadcastValidationRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastResolution::class => \MessageBird\Wire\Normalizer\EmailBroadcastResolutionNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastValidationResult::class => \MessageBird\Wire\Normalizer\EmailBroadcastValidationResultNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastPreviewRequest::class => \MessageBird\Wire\Normalizer\EmailBroadcastPreviewRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastPreviewResult::class => \MessageBird\Wire\Normalizer\EmailBroadcastPreviewResultNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastTestRequest::class => \MessageBird\Wire\Normalizer\EmailBroadcastTestRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastTestResult::class => \MessageBird\Wire\Normalizer\EmailBroadcastTestResultNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastSendNowRequest::class => \MessageBird\Wire\Normalizer\EmailBroadcastSendNowRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastResume::class => \MessageBird\Wire\Normalizer\EmailBroadcastResumeNormalizer::class,

        \MessageBird\Wire\Model\Label::class => \MessageBird\Wire\Normalizer\LabelNormalizer::class,

        \MessageBird\Wire\Model\LabelList::class => \MessageBird\Wire\Normalizer\LabelListNormalizer::class,

        \MessageBird\Wire\Model\LabelCreate::class => \MessageBird\Wire\Normalizer\LabelCreateNormalizer::class,

        \MessageBird\Wire\Model\LabelUpdate::class => \MessageBird\Wire\Normalizer\LabelUpdateNormalizer::class,

        \MessageBird\Wire\Model\AudienceRef::class => \MessageBird\Wire\Normalizer\AudienceRefNormalizer::class,

        \MessageBird\Wire\Model\Contact::class => \MessageBird\Wire\Normalizer\ContactNormalizer::class,

        \MessageBird\Wire\Model\ContactList::class => \MessageBird\Wire\Normalizer\ContactListNormalizer::class,

        \MessageBird\Wire\Model\ContactCreateRequest::class => \MessageBird\Wire\Normalizer\ContactCreateRequestNormalizer::class,

        \MessageBird\Wire\Model\ContactBatchEntry::class => \MessageBird\Wire\Normalizer\ContactBatchEntryNormalizer::class,

        \MessageBird\Wire\Model\ContactUpsertRequest::class => \MessageBird\Wire\Normalizer\ContactUpsertRequestNormalizer::class,

        \MessageBird\Wire\Model\ContactUpsertEntry::class => \MessageBird\Wire\Normalizer\ContactUpsertEntryNormalizer::class,

        \MessageBird\Wire\Model\ContactUpsertError::class => \MessageBird\Wire\Normalizer\ContactUpsertErrorNormalizer::class,

        \MessageBird\Wire\Model\ContactUpsertResultItem::class => \MessageBird\Wire\Normalizer\ContactUpsertResultItemNormalizer::class,

        \MessageBird\Wire\Model\ContactUpsertResult::class => \MessageBird\Wire\Normalizer\ContactUpsertResultNormalizer::class,

        \MessageBird\Wire\Model\ContactUpdateRequest::class => \MessageBird\Wire\Normalizer\ContactUpdateRequestNormalizer::class,

        \MessageBird\Wire\Model\Audience::class => \MessageBird\Wire\Normalizer\AudienceNormalizer::class,

        \MessageBird\Wire\Model\AudienceList::class => \MessageBird\Wire\Normalizer\AudienceListNormalizer::class,

        \MessageBird\Wire\Model\Preference::class => \MessageBird\Wire\Normalizer\PreferenceNormalizer::class,

        \MessageBird\Wire\Model\PreferenceList::class => \MessageBird\Wire\Normalizer\PreferenceListNormalizer::class,

        \MessageBird\Wire\Model\PreferenceIndividualCreate::class => \MessageBird\Wire\Normalizer\PreferenceIndividualCreateNormalizer::class,

        \MessageBird\Wire\Model\PreferenceWriteResult::class => \MessageBird\Wire\Normalizer\PreferenceWriteResultNormalizer::class,

        \MessageBird\Wire\Model\ContactProperty::class => \MessageBird\Wire\Normalizer\ContactPropertyNormalizer::class,

        \MessageBird\Wire\Model\ContactPropertyList::class => \MessageBird\Wire\Normalizer\ContactPropertyListNormalizer::class,

        \MessageBird\Wire\Model\ContactPropertyCreateRequest::class => \MessageBird\Wire\Normalizer\ContactPropertyCreateRequestNormalizer::class,

        \MessageBird\Wire\Model\ContactPropertyUpdateRequest::class => \MessageBird\Wire\Normalizer\ContactPropertyUpdateRequestNormalizer::class,

        \MessageBird\Wire\Model\AudienceCreateRequest::class => \MessageBird\Wire\Normalizer\AudienceCreateRequestNormalizer::class,

        \MessageBird\Wire\Model\AudienceUpdateRequest::class => \MessageBird\Wire\Normalizer\AudienceUpdateRequestNormalizer::class,

        \MessageBird\Wire\Model\AudienceMembershipSummary::class => \MessageBird\Wire\Normalizer\AudienceMembershipSummaryNormalizer::class,

        \MessageBird\Wire\Model\AudienceMembershipResponse::class => \MessageBird\Wire\Normalizer\AudienceMembershipResponseNormalizer::class,

        \MessageBird\Wire\Model\AudienceMembershipStatisticsPeriod::class => \MessageBird\Wire\Normalizer\AudienceMembershipStatisticsPeriodNormalizer::class,

        \MessageBird\Wire\Model\AudienceMembershipStatisticsPoint::class => \MessageBird\Wire\Normalizer\AudienceMembershipStatisticsPointNormalizer::class,

        \MessageBird\Wire\Model\AudienceMembershipStatisticsResponse::class => \MessageBird\Wire\Normalizer\AudienceMembershipStatisticsResponseNormalizer::class,

        \MessageBird\Wire\Model\AudienceMembershipStatisticsResponsePeriod::class => \MessageBird\Wire\Normalizer\AudienceMembershipStatisticsResponsePeriodNormalizer::class,

        \MessageBird\Wire\Model\AudienceMember::class => \MessageBird\Wire\Normalizer\AudienceMemberNormalizer::class,

        \MessageBird\Wire\Model\AudienceMemberList::class => \MessageBird\Wire\Normalizer\AudienceMemberListNormalizer::class,

        \MessageBird\Wire\Model\AudienceContactsAddRequest::class => \MessageBird\Wire\Normalizer\AudienceContactsAddRequestNormalizer::class,

        \MessageBird\Wire\Model\AudienceContactsRemoveRequest::class => \MessageBird\Wire\Normalizer\AudienceContactsRemoveRequestNormalizer::class,

        \MessageBird\Wire\Model\SMSBinary::class => \MessageBird\Wire\Normalizer\SMSBinaryNormalizer::class,

        \MessageBird\Wire\Model\SMSSegments::class => \MessageBird\Wire\Normalizer\SMSSegmentsNormalizer::class,

        \MessageBird\Wire\Model\MessageCost::class => \MessageBird\Wire\Normalizer\MessageCostNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageEffectiveOptions::class => \MessageBird\Wire\Normalizer\SMSMessageEffectiveOptionsNormalizer::class,

        \MessageBird\Wire\Model\SMSError::class => \MessageBird\Wire\Normalizer\SMSErrorNormalizer::class,

        \MessageBird\Wire\Model\SMSFraud::class => \MessageBird\Wire\Normalizer\SMSFraudNormalizer::class,

        \MessageBird\Wire\Model\SMSInReplyToMessage::class => \MessageBird\Wire\Normalizer\SMSInReplyToMessageNormalizer::class,

        \MessageBird\Wire\Model\SMSMedia::class => \MessageBird\Wire\Normalizer\SMSMediaNormalizer::class,

        \MessageBird\Wire\Model\SMSMessage::class => \MessageBird\Wire\Normalizer\SMSMessageNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageBinary::class => \MessageBird\Wire\Normalizer\SMSMessageBinaryNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageOptions::class => \MessageBird\Wire\Normalizer\SMSMessageOptionsNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageFraud::class => \MessageBird\Wire\Normalizer\SMSMessageFraudNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageInReplyToMessage::class => \MessageBird\Wire\Normalizer\SMSMessageInReplyToMessageNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageList::class => \MessageBird\Wire\Normalizer\SMSMessageListNormalizer::class,

        \MessageBird\Wire\Model\SMSSendOptions::class => \MessageBird\Wire\Normalizer\SMSSendOptionsNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplateSend::class => \MessageBird\Wire\Normalizer\SMSTemplateSendNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageSendRequest::class => \MessageBird\Wire\Normalizer\SMSMessageSendRequestNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageSendRequestBinary::class => \MessageBird\Wire\Normalizer\SMSMessageSendRequestBinaryNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageSendRequestOptions::class => \MessageBird\Wire\Normalizer\SMSMessageSendRequestOptionsNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageSendRequestTemplate::class => \MessageBird\Wire\Normalizer\SMSMessageSendRequestTemplateNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageBatchRequest::class => \MessageBird\Wire\Normalizer\SMSMessageBatchRequestNormalizer::class,

        \MessageBird\Wire\Model\SMSBatchSummary::class => \MessageBird\Wire\Normalizer\SMSBatchSummaryNormalizer::class,

        \MessageBird\Wire\Model\SMSMessageBatchResponse::class => \MessageBird\Wire\Normalizer\SMSMessageBatchResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSEvent::class => \MessageBird\Wire\Normalizer\SMSEventNormalizer::class,

        \MessageBird\Wire\Model\SMSEventList::class => \MessageBird\Wire\Normalizer\SMSEventListNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplateLanguageState::class => \MessageBird\Wire\Normalizer\SMSTemplateLanguageStateNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplateSummary::class => \MessageBird\Wire\Normalizer\SMSTemplateSummaryNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplateList::class => \MessageBird\Wire\Normalizer\SMSTemplateListNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplate::class => \MessageBird\Wire\Normalizer\SMSTemplateNormalizer::class,

        \MessageBird\Wire\Model\TemplateVariable::class => \MessageBird\Wire\Normalizer\TemplateVariableNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplateVersionSummary::class => \MessageBird\Wire\Normalizer\SMSTemplateVersionSummaryNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplateVersionList::class => \MessageBird\Wire\Normalizer\SMSTemplateVersionListNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplateVersionLanguage::class => \MessageBird\Wire\Normalizer\SMSTemplateVersionLanguageNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplateVersion::class => \MessageBird\Wire\Normalizer\SMSTemplateVersionNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplateLanguageSummary::class => \MessageBird\Wire\Normalizer\SMSTemplateLanguageSummaryNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplateLanguageList::class => \MessageBird\Wire\Normalizer\SMSTemplateLanguageListNormalizer::class,

        \MessageBird\Wire\Model\SMSTemplateLanguage::class => \MessageBird\Wire\Normalizer\SMSTemplateLanguageNormalizer::class,

        \MessageBird\Wire\Model\SMSSuppression::class => \MessageBird\Wire\Normalizer\SMSSuppressionNormalizer::class,

        \MessageBird\Wire\Model\SMSSuppressionList::class => \MessageBird\Wire\Normalizer\SMSSuppressionListNormalizer::class,

        \MessageBird\Wire\Model\SMSSuppressionCreate::class => \MessageBird\Wire\Normalizer\SMSSuppressionCreateNormalizer::class,

        \MessageBird\Wire\Model\SMSKeywordRule::class => \MessageBird\Wire\Normalizer\SMSKeywordRuleNormalizer::class,

        \MessageBird\Wire\Model\SMSKeywordRuleList::class => \MessageBird\Wire\Normalizer\SMSKeywordRuleListNormalizer::class,

        \MessageBird\Wire\Model\SMSKeywordRuleCreate::class => \MessageBird\Wire\Normalizer\SMSKeywordRuleCreateNormalizer::class,

        \MessageBird\Wire\Model\SMSKeywordRuleUpdate::class => \MessageBird\Wire\Normalizer\SMSKeywordRuleUpdateNormalizer::class,

        \MessageBird\Wire\Model\ComplianceReusableDocument::class => \MessageBird\Wire\Normalizer\ComplianceReusableDocumentNormalizer::class,

        \MessageBird\Wire\Model\ComplianceRequirementFieldOptionCondition::class => \MessageBird\Wire\Normalizer\ComplianceRequirementFieldOptionConditionNormalizer::class,

        \MessageBird\Wire\Model\ComplianceRequirementFieldOption::class => \MessageBird\Wire\Normalizer\ComplianceRequirementFieldOptionNormalizer::class,

        \MessageBird\Wire\Model\ComplianceRequirementFieldOptionOfferedWhen::class => \MessageBird\Wire\Normalizer\ComplianceRequirementFieldOptionOfferedWhenNormalizer::class,

        \MessageBird\Wire\Model\ComplianceFieldValidation::class => \MessageBird\Wire\Normalizer\ComplianceFieldValidationNormalizer::class,

        \MessageBird\Wire\Model\ComplianceRequirementField::class => \MessageBird\Wire\Normalizer\ComplianceRequirementFieldNormalizer::class,

        \MessageBird\Wire\Model\ComplianceRequirementFieldValidation::class => \MessageBird\Wire\Normalizer\ComplianceRequirementFieldValidationNormalizer::class,

        \MessageBird\Wire\Model\Attachment::class => \MessageBird\Wire\Normalizer\AttachmentNormalizer::class,

        \MessageBird\Wire\Model\ComplianceIdentityAnswer::class => \MessageBird\Wire\Normalizer\ComplianceIdentityAnswerNormalizer::class,

        \MessageBird\Wire\Model\ComplianceIdentity::class => \MessageBird\Wire\Normalizer\ComplianceIdentityNormalizer::class,

        \MessageBird\Wire\Model\ComplianceIdentityList::class => \MessageBird\Wire\Normalizer\ComplianceIdentityListNormalizer::class,

        \MessageBird\Wire\Model\ComplianceIdentityCreate::class => \MessageBird\Wire\Normalizer\ComplianceIdentityCreateNormalizer::class,

        \MessageBird\Wire\Model\ValidationError::class => \MessageBird\Wire\Normalizer\ValidationErrorNormalizer::class,

        \MessageBird\Wire\Model\ComplianceIdentityUpdate::class => \MessageBird\Wire\Normalizer\ComplianceIdentityUpdateNormalizer::class,

        \MessageBird\Wire\Model\AttachmentList::class => \MessageBird\Wire\Normalizer\AttachmentListNormalizer::class,

        \MessageBird\Wire\Model\AttachmentUpload::class => \MessageBird\Wire\Normalizer\AttachmentUploadNormalizer::class,

        \MessageBird\Wire\Model\AssetUploadFile::class => \MessageBird\Wire\Normalizer\AssetUploadFileNormalizer::class,

        \MessageBird\Wire\Model\AssetUploadSessionCreate::class => \MessageBird\Wire\Normalizer\AssetUploadSessionCreateNormalizer::class,

        \MessageBird\Wire\Model\AssetUploadSessionResult::class => \MessageBird\Wire\Normalizer\AssetUploadSessionResultNormalizer::class,

        \MessageBird\Wire\Model\AssetUploadSessionLastError::class => \MessageBird\Wire\Normalizer\AssetUploadSessionLastErrorNormalizer::class,

        \MessageBird\Wire\Model\AssetUploadInstruction::class => \MessageBird\Wire\Normalizer\AssetUploadInstructionNormalizer::class,

        \MessageBird\Wire\Model\AssetUploadSessionInstruction::class => \MessageBird\Wire\Normalizer\AssetUploadSessionInstructionNormalizer::class,

        \MessageBird\Wire\Model\Asset::class => \MessageBird\Wire\Normalizer\AssetNormalizer::class,

        \MessageBird\Wire\Model\AssetUploadSessionDetails::class => \MessageBird\Wire\Normalizer\AssetUploadSessionDetailsNormalizer::class,

        \MessageBird\Wire\Model\AssetUploadSessionPrepared::class => \MessageBird\Wire\Normalizer\AssetUploadSessionPreparedNormalizer::class,

        \MessageBird\Wire\Model\AssetUploadSessionPreparedUpload::class => \MessageBird\Wire\Normalizer\AssetUploadSessionPreparedUploadNormalizer::class,

        \MessageBird\Wire\Model\AssetUploadBrowserHandoff::class => \MessageBird\Wire\Normalizer\AssetUploadBrowserHandoffNormalizer::class,

        \MessageBird\Wire\Model\AssetUploadBrowserHandoffSession::class => \MessageBird\Wire\Normalizer\AssetUploadBrowserHandoffSessionNormalizer::class,

        \MessageBird\Wire\Model\AssetList::class => \MessageBird\Wire\Normalizer\AssetListNormalizer::class,

        \MessageBird\Wire\Model\AssetUpload::class => \MessageBird\Wire\Normalizer\AssetUploadNormalizer::class,

        \MessageBird\Wire\Model\AssetUpdate::class => \MessageBird\Wire\Normalizer\AssetUpdateNormalizer::class,

        \MessageBird\Wire\Model\AssetReference::class => \MessageBird\Wire\Normalizer\AssetReferenceNormalizer::class,

        \MessageBird\Wire\Model\AssetReferenceList::class => \MessageBird\Wire\Normalizer\AssetReferenceListNormalizer::class,

        \MessageBird\Wire\Model\AssetFolder::class => \MessageBird\Wire\Normalizer\AssetFolderNormalizer::class,

        \MessageBird\Wire\Model\AssetFolderList::class => \MessageBird\Wire\Normalizer\AssetFolderListNormalizer::class,

        \MessageBird\Wire\Model\AssetFolderCreate::class => \MessageBird\Wire\Normalizer\AssetFolderCreateNormalizer::class,

        \MessageBird\Wire\Model\AssetFolderUpdate::class => \MessageBird\Wire\Normalizer\AssetFolderUpdateNormalizer::class,

        \MessageBird\Wire\Model\ComplianceRequirement::class => \MessageBird\Wire\Normalizer\ComplianceRequirementNormalizer::class,

        \MessageBird\Wire\Model\ComplianceRequirementObligation::class => \MessageBird\Wire\Normalizer\ComplianceRequirementObligationNormalizer::class,

        \MessageBird\Wire\Model\ComplianceSubmissionIdentity::class => \MessageBird\Wire\Normalizer\ComplianceSubmissionIdentityNormalizer::class,

        \MessageBird\Wire\Model\ComplianceAnswer::class => \MessageBird\Wire\Normalizer\ComplianceAnswerNormalizer::class,

        \MessageBird\Wire\Model\ComplianceSubmissionCreate::class => \MessageBird\Wire\Normalizer\ComplianceSubmissionCreateNormalizer::class,

        \MessageBird\Wire\Model\ComplianceDomainProof::class => \MessageBird\Wire\Normalizer\ComplianceDomainProofNormalizer::class,

        \MessageBird\Wire\Model\ComplianceSubmissionItem::class => \MessageBird\Wire\Normalizer\ComplianceSubmissionItemNormalizer::class,

        \MessageBird\Wire\Model\ComplianceSubmission::class => \MessageBird\Wire\Normalizer\ComplianceSubmissionNormalizer::class,

        \MessageBird\Wire\Model\ComplianceSubmissionDomainProof::class => \MessageBird\Wire\Normalizer\ComplianceSubmissionDomainProofNormalizer::class,

        \MessageBird\Wire\Model\ComplianceSubmissionResupply::class => \MessageBird\Wire\Normalizer\ComplianceSubmissionResupplyNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsSeriesPeriod::class => \MessageBird\Wire\Normalizer\SMSStatsSeriesPeriodNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsResponse::class => \MessageBird\Wire\Normalizer\SMSStatsResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSOriginatorStatsPoint::class => \MessageBird\Wire\Normalizer\SMSOriginatorStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSOriginatorStatsPointDelivery::class => \MessageBird\Wire\Normalizer\SMSOriginatorStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\SMSOriginatorStatsPointLatency::class => \MessageBird\Wire\Normalizer\SMSOriginatorStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsByOriginatorResponse::class => \MessageBird\Wire\Normalizer\SMSStatsByOriginatorResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSCostCenterStatsPoint::class => \MessageBird\Wire\Normalizer\SMSCostCenterStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSCostCenterStatsPointDelivery::class => \MessageBird\Wire\Normalizer\SMSCostCenterStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\SMSCostCenterStatsPointLatency::class => \MessageBird\Wire\Normalizer\SMSCostCenterStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsByCostCenterResponse::class => \MessageBird\Wire\Normalizer\SMSStatsByCostCenterResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSStatusStatsPoint::class => \MessageBird\Wire\Normalizer\SMSStatusStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsByStatusResponse::class => \MessageBird\Wire\Normalizer\SMSStatsByStatusResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundStatsResponse::class => \MessageBird\Wire\Normalizer\SMSInboundStatsResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundNumberStatsPoint::class => \MessageBird\Wire\Normalizer\SMSInboundNumberStatsPointNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundStatsByNumberResponse::class => \MessageBird\Wire\Normalizer\SMSInboundStatsByNumberResponseNormalizer::class,

        \MessageBird\Wire\Model\SMSSenderDestinations::class => \MessageBird\Wire\Normalizer\SMSSenderDestinationsNormalizer::class,

        \MessageBird\Wire\Model\SMSSender::class => \MessageBird\Wire\Normalizer\SMSSenderNormalizer::class,

        \MessageBird\Wire\Model\SMSSenderList::class => \MessageBird\Wire\Normalizer\SMSSenderListNormalizer::class,

        \MessageBird\Wire\Model\SMSSenderCreate::class => \MessageBird\Wire\Normalizer\SMSSenderCreateNormalizer::class,

        \MessageBird\Wire\Model\SMSSenderRequirement::class => \MessageBird\Wire\Normalizer\SMSSenderRequirementNormalizer::class,

        \MessageBird\Wire\Model\SMSSenderProgram::class => \MessageBird\Wire\Normalizer\SMSSenderProgramNormalizer::class,

        \MessageBird\Wire\Model\SMSSenderRequirementList::class => \MessageBird\Wire\Normalizer\SMSSenderRequirementListNormalizer::class,

        \MessageBird\Wire\Model\SMSCountryRegistrationCreate::class => \MessageBird\Wire\Normalizer\SMSCountryRegistrationCreateNormalizer::class,

        \MessageBird\Wire\Model\SMSCountryRegistration::class => \MessageBird\Wire\Normalizer\SMSCountryRegistrationNormalizer::class,

        \MessageBird\Wire\Model\PhoneNumberLookupRequest::class => \MessageBird\Wire\Normalizer\PhoneNumberLookupRequestNormalizer::class,

        \MessageBird\Wire\Model\LookupClassification::class => \MessageBird\Wire\Normalizer\LookupClassificationNormalizer::class,

        \MessageBird\Wire\Model\LookupPresence::class => \MessageBird\Wire\Normalizer\LookupPresenceNormalizer::class,

        \MessageBird\Wire\Model\LookupRoaming::class => \MessageBird\Wire\Normalizer\LookupRoamingNormalizer::class,

        \MessageBird\Wire\Model\LookupSimSwap::class => \MessageBird\Wire\Normalizer\LookupSimSwapNormalizer::class,

        \MessageBird\Wire\Model\LookupPortingEvent::class => \MessageBird\Wire\Normalizer\LookupPortingEventNormalizer::class,

        \MessageBird\Wire\Model\LookupPorting::class => \MessageBird\Wire\Normalizer\LookupPortingNormalizer::class,

        \MessageBird\Wire\Model\LookupScore::class => \MessageBird\Wire\Normalizer\LookupScoreNormalizer::class,

        \MessageBird\Wire\Model\PhoneNumberLookup::class => \MessageBird\Wire\Normalizer\PhoneNumberLookupNormalizer::class,

        \MessageBird\Wire\Model\PhoneNumberLookupNetworkInfo::class => \MessageBird\Wire\Normalizer\PhoneNumberLookupNetworkInfoNormalizer::class,

        \MessageBird\Wire\Model\PhoneNumberLookupOriginalNetworkInfo::class => \MessageBird\Wire\Normalizer\PhoneNumberLookupOriginalNetworkInfoNormalizer::class,

        \MessageBird\Wire\Model\PhoneNumberLookupClassification::class => \MessageBird\Wire\Normalizer\PhoneNumberLookupClassificationNormalizer::class,

        \MessageBird\Wire\Model\PhoneNumberLookupPresence::class => \MessageBird\Wire\Normalizer\PhoneNumberLookupPresenceNormalizer::class,

        \MessageBird\Wire\Model\PhoneNumberLookupRoaming::class => \MessageBird\Wire\Normalizer\PhoneNumberLookupRoamingNormalizer::class,

        \MessageBird\Wire\Model\PhoneNumberLookupSimSwap::class => \MessageBird\Wire\Normalizer\PhoneNumberLookupSimSwapNormalizer::class,

        \MessageBird\Wire\Model\PhoneNumberLookupPorting::class => \MessageBird\Wire\Normalizer\PhoneNumberLookupPortingNormalizer::class,

        \MessageBird\Wire\Model\PhoneNumberLookupScore::class => \MessageBird\Wire\Normalizer\PhoneNumberLookupScoreNormalizer::class,

        \MessageBird\Wire\Model\EmailLookupRequest::class => \MessageBird\Wire\Normalizer\EmailLookupRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailLookup::class => \MessageBird\Wire\Normalizer\EmailLookupNormalizer::class,

        \MessageBird\Wire\Model\EmailLookupBatchRequest::class => \MessageBird\Wire\Normalizer\EmailLookupBatchRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailLookupBatchItem::class => \MessageBird\Wire\Normalizer\EmailLookupBatchItemNormalizer::class,

        \MessageBird\Wire\Model\EmailLookupBatchResponse::class => \MessageBird\Wire\Normalizer\EmailLookupBatchResponseNormalizer::class,

        \MessageBird\Wire\Model\FlashCallTo::class => \MessageBird\Wire\Normalizer\FlashCallToNormalizer::class,

        \MessageBird\Wire\Model\FlashCallCreateRequest::class => \MessageBird\Wire\Normalizer\FlashCallCreateRequestNormalizer::class,

        \MessageBird\Wire\Model\VerificationTo::class => \MessageBird\Wire\Normalizer\VerificationToNormalizer::class,

        \MessageBird\Wire\Model\VerificationChannelEntry::class => \MessageBird\Wire\Normalizer\VerificationChannelEntryNormalizer::class,

        \MessageBird\Wire\Model\VerificationFlashCall::class => \MessageBird\Wire\Normalizer\VerificationFlashCallNormalizer::class,

        \MessageBird\Wire\Model\Verification::class => \MessageBird\Wire\Normalizer\VerificationNormalizer::class,

        \MessageBird\Wire\Model\VerificationFlashCallSetup::class => \MessageBird\Wire\Normalizer\VerificationFlashCallSetupNormalizer::class,

        \MessageBird\Wire\Model\VerificationFlashCallSetupSpendLimit::class => \MessageBird\Wire\Normalizer\VerificationFlashCallSetupSpendLimitNormalizer::class,

        \MessageBird\Wire\Model\VerificationFlashCallSetupDefaultSpendLimit::class => \MessageBird\Wire\Normalizer\VerificationFlashCallSetupDefaultSpendLimitNormalizer::class,

        \MessageBird\Wire\Model\VerificationFlashCallSetupMaxSpendLimit::class => \MessageBird\Wire\Normalizer\VerificationFlashCallSetupMaxSpendLimitNormalizer::class,

        \MessageBird\Wire\Model\VerificationFlashCallSetupWorkspaceSpendLimit::class => \MessageBird\Wire\Normalizer\VerificationFlashCallSetupWorkspaceSpendLimitNormalizer::class,

        \MessageBird\Wire\Model\VerificationFlashCallSetupSavedWorkspaceSpendLimit::class => \MessageBird\Wire\Normalizer\VerificationFlashCallSetupSavedWorkspaceSpendLimitNormalizer::class,

        \MessageBird\Wire\Model\VerificationFlashCallSetupUpdate::class => \MessageBird\Wire\Normalizer\VerificationFlashCallSetupUpdateNormalizer::class,

        \MessageBird\Wire\Model\VerificationFlashCallSetupUpdateWorkspaceSpendLimit::class => \MessageBird\Wire\Normalizer\VerificationFlashCallSetupUpdateWorkspaceSpendLimitNormalizer::class,

        \MessageBird\Wire\Model\FlashCallCheckRequest::class => \MessageBird\Wire\Normalizer\FlashCallCheckRequestNormalizer::class,

        \MessageBird\Wire\Model\VerificationCheckResult::class => \MessageBird\Wire\Normalizer\VerificationCheckResultNormalizer::class,

        \MessageBird\Wire\Model\VerificationList::class => \MessageBird\Wire\Normalizer\VerificationListNormalizer::class,

        \MessageBird\Wire\Model\VerificationOptions::class => \MessageBird\Wire\Normalizer\VerificationOptionsNormalizer::class,

        \MessageBird\Wire\Model\VerificationCreateRequest::class => \MessageBird\Wire\Normalizer\VerificationCreateRequestNormalizer::class,

        \MessageBird\Wire\Model\VerificationCheckRequest::class => \MessageBird\Wire\Normalizer\VerificationCheckRequestNormalizer::class,

        \MessageBird\Wire\Model\VerificationNextChannelRequest::class => \MessageBird\Wire\Normalizer\VerificationNextChannelRequestNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppCallingPermissionRecipient::class => \MessageBird\Wire\Normalizer\WhatsAppCallingPermissionRecipientNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppCallingPermission::class => \MessageBird\Wire\Normalizer\WhatsAppCallingPermissionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppCallingPermissionTo::class => \MessageBird\Wire\Normalizer\WhatsAppCallingPermissionToNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppCallingPermissionList::class => \MessageBird\Wire\Normalizer\WhatsAppCallingPermissionListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateExampleParameter::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateExampleParameterNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateSupportedApp::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateSupportedAppNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateButton::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateButtonNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateCardComponent::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateCardComponentNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateCard::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateCardNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateComponent::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateComponentNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppAddress::class => \MessageBird\Wire\Normalizer\WhatsAppAddressNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppLocationSend::class => \MessageBird\Wire\Normalizer\WhatsAppLocationSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageTemplateComponentParameter::class => \MessageBird\Wire\Normalizer\WhatsAppMessageTemplateComponentParameterNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageTemplateComponentParameterLocation::class => \MessageBird\Wire\Normalizer\WhatsAppMessageTemplateComponentParameterLocationNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageTemplateCardComponent::class => \MessageBird\Wire\Normalizer\WhatsAppMessageTemplateCardComponentNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageTemplateCard::class => \MessageBird\Wire\Normalizer\WhatsAppMessageTemplateCardNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageTemplateComponent::class => \MessageBird\Wire\Normalizer\WhatsAppMessageTemplateComponentNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageTemplate::class => \MessageBird\Wire\Normalizer\WhatsAppMessageTemplateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppText::class => \MessageBird\Wire\Normalizer\WhatsAppTextNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppImage::class => \MessageBird\Wire\Normalizer\WhatsAppImageNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppVideo::class => \MessageBird\Wire\Normalizer\WhatsAppVideoNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppAudio::class => \MessageBird\Wire\Normalizer\WhatsAppAudioNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppSticker::class => \MessageBird\Wire\Normalizer\WhatsAppStickerNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppDocument::class => \MessageBird\Wire\Normalizer\WhatsAppDocumentNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppLocation::class => \MessageBird\Wire\Normalizer\WhatsAppLocationNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactName::class => \MessageBird\Wire\Normalizer\WhatsAppContactNameNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactOrg::class => \MessageBird\Wire\Normalizer\WhatsAppContactOrgNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactPhone::class => \MessageBird\Wire\Normalizer\WhatsAppContactPhoneNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactEmail::class => \MessageBird\Wire\Normalizer\WhatsAppContactEmailNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactUrl::class => \MessageBird\Wire\Normalizer\WhatsAppContactUrlNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactAddress::class => \MessageBird\Wire\Normalizer\WhatsAppContactAddressNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactCard::class => \MessageBird\Wire\Normalizer\WhatsAppContactCardNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactCardName::class => \MessageBird\Wire\Normalizer\WhatsAppContactCardNameNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactCardOrg::class => \MessageBird\Wire\Normalizer\WhatsAppContactCardOrgNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveHeader::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveHeaderNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveQuickReplyButton::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveQuickReplyButtonNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveCtaUrl::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveCtaUrlNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveButton::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveButtonNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveButtonQuickReply::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveButtonQuickReplyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveButtonCtaUrl::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveButtonCtaUrlNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveListRow::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveListRowNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveListSection::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveListSectionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveList::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveCard::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveCardNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveCardHeader::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveCardHeaderNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveVoiceCall::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveVoiceCallNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractive::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReferralMedia::class => \MessageBird\Wire\Normalizer\WhatsAppReferralMediaNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReferral::class => \MessageBird\Wire\Normalizer\WhatsAppReferralNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppCallPermissionReply::class => \MessageBird\Wire\Normalizer\WhatsAppCallPermissionReplyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveReply::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveReplyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveReplyButton::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveReplyButtonNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveReplyList::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveReplyListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveReplyCallPermission::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveReplyCallPermissionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppUnsupported::class => \MessageBird\Wire\Normalizer\WhatsAppUnsupportedNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReaction::class => \MessageBird\Wire\Normalizer\WhatsAppReactionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReactionFrom::class => \MessageBird\Wire\Normalizer\WhatsAppReactionFromNormalizer::class,

        \MessageBird\Wire\Model\Actor::class => \MessageBird\Wire\Normalizer\ActorNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppError::class => \MessageBird\Wire\Normalizer\WhatsAppErrorNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessage::class => \MessageBird\Wire\Normalizer\WhatsAppMessageNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageFrom::class => \MessageBird\Wire\Normalizer\WhatsAppMessageFromNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageTo::class => \MessageBird\Wire\Normalizer\WhatsAppMessageToNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageText::class => \MessageBird\Wire\Normalizer\WhatsAppMessageTextNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageImage::class => \MessageBird\Wire\Normalizer\WhatsAppMessageImageNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageVideo::class => \MessageBird\Wire\Normalizer\WhatsAppMessageVideoNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageAudio::class => \MessageBird\Wire\Normalizer\WhatsAppMessageAudioNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageSticker::class => \MessageBird\Wire\Normalizer\WhatsAppMessageStickerNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageDocument::class => \MessageBird\Wire\Normalizer\WhatsAppMessageDocumentNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageLocation::class => \MessageBird\Wire\Normalizer\WhatsAppMessageLocationNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageInteractive::class => \MessageBird\Wire\Normalizer\WhatsAppMessageInteractiveNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageReferral::class => \MessageBird\Wire\Normalizer\WhatsAppMessageReferralNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageInteractiveReply::class => \MessageBird\Wire\Normalizer\WhatsAppMessageInteractiveReplyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageUnsupported::class => \MessageBird\Wire\Normalizer\WhatsAppMessageUnsupportedNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageList::class => \MessageBird\Wire\Normalizer\WhatsAppMessageListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateSend::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTextSend::class => \MessageBird\Wire\Normalizer\WhatsAppTextSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppImageSend::class => \MessageBird\Wire\Normalizer\WhatsAppImageSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppVideoSend::class => \MessageBird\Wire\Normalizer\WhatsAppVideoSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppAudioSend::class => \MessageBird\Wire\Normalizer\WhatsAppAudioSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStickerSend::class => \MessageBird\Wire\Normalizer\WhatsAppStickerSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppDocumentSend::class => \MessageBird\Wire\Normalizer\WhatsAppDocumentSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveHeaderSend::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveHeaderSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveQuickReplyButtonSend::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveQuickReplyButtonSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveCtaUrlSend::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveCtaUrlSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveButtonSend::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveButtonSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveButtonSendQuickReply::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveButtonSendQuickReplyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveButtonSendCtaUrl::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveButtonSendCtaUrlNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveListRowSend::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveListRowSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveListSectionSend::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveListSectionSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveListSend::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveListSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveCardHeaderSend::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveCardHeaderSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveCardSend::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveCardSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveCardSendHeader::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveCardSendHeaderNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveVoiceCallSend::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveVoiceCallSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveSend::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveSendHeader::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveSendHeaderNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveSendList::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveSendListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveSendCtaUrl::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveSendCtaUrlNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveSendVoiceCall::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveSendVoiceCallNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactNameSend::class => \MessageBird\Wire\Normalizer\WhatsAppContactNameSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactOrgSend::class => \MessageBird\Wire\Normalizer\WhatsAppContactOrgSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactPhoneSend::class => \MessageBird\Wire\Normalizer\WhatsAppContactPhoneSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactEmailSend::class => \MessageBird\Wire\Normalizer\WhatsAppContactEmailSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactUrlSend::class => \MessageBird\Wire\Normalizer\WhatsAppContactUrlSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactAddressSend::class => \MessageBird\Wire\Normalizer\WhatsAppContactAddressSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactCardSend::class => \MessageBird\Wire\Normalizer\WhatsAppContactCardSendNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactCardSendName::class => \MessageBird\Wire\Normalizer\WhatsAppContactCardSendNameNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppContactCardSendOrg::class => \MessageBird\Wire\Normalizer\WhatsAppContactCardSendOrgNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageSendRequest::class => \MessageBird\Wire\Normalizer\WhatsAppMessageSendRequestNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageSendRequestTemplate::class => \MessageBird\Wire\Normalizer\WhatsAppMessageSendRequestTemplateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageSendRequestText::class => \MessageBird\Wire\Normalizer\WhatsAppMessageSendRequestTextNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageSendRequestImage::class => \MessageBird\Wire\Normalizer\WhatsAppMessageSendRequestImageNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageSendRequestVideo::class => \MessageBird\Wire\Normalizer\WhatsAppMessageSendRequestVideoNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageSendRequestAudio::class => \MessageBird\Wire\Normalizer\WhatsAppMessageSendRequestAudioNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageSendRequestSticker::class => \MessageBird\Wire\Normalizer\WhatsAppMessageSendRequestStickerNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageSendRequestDocument::class => \MessageBird\Wire\Normalizer\WhatsAppMessageSendRequestDocumentNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageSendRequestLocation::class => \MessageBird\Wire\Normalizer\WhatsAppMessageSendRequestLocationNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageSendRequestInteractive::class => \MessageBird\Wire\Normalizer\WhatsAppMessageSendRequestInteractiveNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReadReceiptRequest::class => \MessageBird\Wire\Normalizer\WhatsAppReadReceiptRequestNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReadReceipt::class => \MessageBird\Wire\Normalizer\WhatsAppReadReceiptNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppEvent::class => \MessageBird\Wire\Normalizer\WhatsAppEventNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppEventRecipient::class => \MessageBird\Wire\Normalizer\WhatsAppEventRecipientNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppEventList::class => \MessageBird\Wire\Normalizer\WhatsAppEventListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppFileUpload::class => \MessageBird\Wire\Normalizer\WhatsAppFileUploadNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppFile::class => \MessageBird\Wire\Normalizer\WhatsAppFileNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReactionUpsert::class => \MessageBird\Wire\Normalizer\WhatsAppReactionUpsertNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReactionAccepted::class => \MessageBird\Wire\Normalizer\WhatsAppReactionAcceptedNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReactionEvent::class => \MessageBird\Wire\Normalizer\WhatsAppReactionEventNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReactionEventFrom::class => \MessageBird\Wire\Normalizer\WhatsAppReactionEventFromNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReactionEventList::class => \MessageBird\Wire\Normalizer\WhatsAppReactionEventListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppConversationRecipient::class => \MessageBird\Wire\Normalizer\WhatsAppConversationRecipientNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppConversationServiceWindow::class => \MessageBird\Wire\Normalizer\WhatsAppConversationServiceWindowNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppConversationLastMessage::class => \MessageBird\Wire\Normalizer\WhatsAppConversationLastMessageNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppConversation::class => \MessageBird\Wire\Normalizer\WhatsAppConversationNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppConversationList::class => \MessageBird\Wire\Normalizer\WhatsAppConversationListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppConversationUpdateRequest::class => \MessageBird\Wire\Normalizer\WhatsAppConversationUpdateRequestNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppConversationEvent::class => \MessageBird\Wire\Normalizer\WhatsAppConversationEventNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppConversationEventList::class => \MessageBird\Wire\Normalizer\WhatsAppConversationEventListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupError::class => \MessageBird\Wire\Normalizer\WhatsAppGroupErrorNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupOperationResult::class => \MessageBird\Wire\Normalizer\WhatsAppGroupOperationResultNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupOperation::class => \MessageBird\Wire\Normalizer\WhatsAppGroupOperationNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupParticipant::class => \MessageBird\Wire\Normalizer\WhatsAppGroupParticipantNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupPinnedMessage::class => \MessageBird\Wire\Normalizer\WhatsAppGroupPinnedMessageNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroup::class => \MessageBird\Wire\Normalizer\WhatsAppGroupNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupList::class => \MessageBird\Wire\Normalizer\WhatsAppGroupListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupCreate::class => \MessageBird\Wire\Normalizer\WhatsAppGroupCreateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupUpdate::class => \MessageBird\Wire\Normalizer\WhatsAppGroupUpdateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupInviteLink::class => \MessageBird\Wire\Normalizer\WhatsAppGroupInviteLinkNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupPinnedMessageCreate::class => \MessageBird\Wire\Normalizer\WhatsAppGroupPinnedMessageCreateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupJoinRequest::class => \MessageBird\Wire\Normalizer\WhatsAppGroupJoinRequestNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupJoinRequestList::class => \MessageBird\Wire\Normalizer\WhatsAppGroupJoinRequestListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupJoinRequestDecision::class => \MessageBird\Wire\Normalizer\WhatsAppGroupJoinRequestDecisionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupJoinRequestFailure::class => \MessageBird\Wire\Normalizer\WhatsAppGroupJoinRequestFailureNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupJoinRequestFailureError::class => \MessageBird\Wire\Normalizer\WhatsAppGroupJoinRequestFailureErrorNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppGroupJoinRequestDecisionResult::class => \MessageBird\Wire\Normalizer\WhatsAppGroupJoinRequestDecisionResultNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateQuality::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateQualityNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateRejection::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateRejectionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateSubmissionError::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateSubmissionErrorNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageState::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageStateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageStateRejection::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageStateRejectionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageStateError::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageStateErrorNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplate::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateList::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateExampleParameterWrite::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateExampleParameterWriteNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateSupportedAppWrite::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateSupportedAppWriteNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateButtonWrite::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateButtonWriteNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateCardComponentWrite::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateCardComponentWriteNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateCardWrite::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateCardWriteNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateComponentWrite::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateComponentWriteNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageUpsert::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageUpsertNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageUpsertParameterBindings::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageUpsertParameterBindingsNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageUpsertOptimizationSpec::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageUpsertOptimizationSpecNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateCreate::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateCreateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateSubmitProblem::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateSubmitProblemNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateUpdate::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateUpdateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateVersionSummary::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateVersionSummaryNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateVersionList::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateVersionListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateVersionLanguage::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateVersionLanguageNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateVersionLanguageParameterBindings::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateVersionLanguageParameterBindingsNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateVersionLanguageRejection::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateVersionLanguageRejectionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateVersionLanguageError::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateVersionLanguageErrorNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateVersion::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateVersionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateEvent::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateEventNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateEventList::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateEventListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateDuplicate::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateDuplicateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateSubmit::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateSubmitNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateSubmitResult::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateSubmitResultNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateSubmitResultVersion::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateSubmitResultVersionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageSummary::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageSummaryNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageList::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplatePause::class => \MessageBird\Wire\Normalizer\WhatsAppTemplatePauseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguage::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageParameterBindings::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageParameterBindingsNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageOptimizationSpec::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageOptimizationSpecNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageRejection::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageRejectionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageError::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageErrorNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageSaved::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageSavedNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateLanguageDiscard::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateLanguageDiscardNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsSeriesPeriod::class => \MessageBird\Wire\Normalizer\WhatsAppStatsSeriesPeriodNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsResponse::class => \MessageBird\Wire\Normalizer\WhatsAppStatsResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateStatsPoint::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateStatsPointNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateStatsPointDelivery::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateStatsPointEngagement::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppTemplateStatsPointLatency::class => \MessageBird\Wire\Normalizer\WhatsAppTemplateStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsByTemplateResponse::class => \MessageBird\Wire\Normalizer\WhatsAppStatsByTemplateResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppPhoneNumberStatsPoint::class => \MessageBird\Wire\Normalizer\WhatsAppPhoneNumberStatsPointNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppPhoneNumberStatsPointDelivery::class => \MessageBird\Wire\Normalizer\WhatsAppPhoneNumberStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppPhoneNumberStatsPointEngagement::class => \MessageBird\Wire\Normalizer\WhatsAppPhoneNumberStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppPhoneNumberStatsPointLatency::class => \MessageBird\Wire\Normalizer\WhatsAppPhoneNumberStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsByPhoneNumberResponse::class => \MessageBird\Wire\Normalizer\WhatsAppStatsByPhoneNumberResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundStatsResponse::class => \MessageBird\Wire\Normalizer\WhatsAppInboundStatsResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundPhoneNumberStatsPoint::class => \MessageBird\Wire\Normalizer\WhatsAppInboundPhoneNumberStatsPointNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundStatsByPhoneNumberResponse::class => \MessageBird\Wire\Normalizer\WhatsAppInboundStatsByPhoneNumberResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundAdStatsPoint::class => \MessageBird\Wire\Normalizer\WhatsAppInboundAdStatsPointNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundStatsByAdResponse::class => \MessageBird\Wire\Normalizer\WhatsAppInboundStatsByAdResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundPostStatsPoint::class => \MessageBird\Wire\Normalizer\WhatsAppInboundPostStatsPointNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundStatsByPostResponse::class => \MessageBird\Wire\Normalizer\WhatsAppInboundStatsByPostResponseNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppAgentNotificationError::class => \MessageBird\Wire\Normalizer\WhatsAppAgentNotificationErrorNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppAgentNotification::class => \MessageBird\Wire\Normalizer\WhatsAppAgentNotificationNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppAgentNotificationList::class => \MessageBird\Wire\Normalizer\WhatsAppAgentNotificationListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppAgentNotificationCreate::class => \MessageBird\Wire\Normalizer\WhatsAppAgentNotificationCreateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberList::class => \MessageBird\Wire\Normalizer\WhatsAppNumberListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberCreate::class => \MessageBird\Wire\Normalizer\WhatsAppNumberCreateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberUpdate::class => \MessageBird\Wire\Normalizer\WhatsAppNumberUpdateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberEvent::class => \MessageBird\Wire\Normalizer\WhatsAppNumberEventNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberEventList::class => \MessageBird\Wire\Normalizer\WhatsAppNumberEventListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberCallButton::class => \MessageBird\Wire\Normalizer\WhatsAppNumberCallButtonNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberCallHoursRange::class => \MessageBird\Wire\Normalizer\WhatsAppNumberCallHoursRangeNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberCallHoursWeekly::class => \MessageBird\Wire\Normalizer\WhatsAppNumberCallHoursWeeklyNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberCallHoliday::class => \MessageBird\Wire\Normalizer\WhatsAppNumberCallHolidayNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberCallingRestriction::class => \MessageBird\Wire\Normalizer\WhatsAppNumberCallingRestrictionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberCalling::class => \MessageBird\Wire\Normalizer\WhatsAppNumberCallingNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberCallingCallHours::class => \MessageBird\Wire\Normalizer\WhatsAppNumberCallingCallHoursNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberCallingUpdate::class => \MessageBird\Wire\Normalizer\WhatsAppNumberCallingUpdateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberCallingUpdateCallButton::class => \MessageBird\Wire\Normalizer\WhatsAppNumberCallingUpdateCallButtonNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberCallingUpdateCallHours::class => \MessageBird\Wire\Normalizer\WhatsAppNumberCallingUpdateCallHoursNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberProfile::class => \MessageBird\Wire\Normalizer\WhatsAppNumberProfileNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccount::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountEvent::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountEventNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountEventList::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountEventListNormalizer::class,

        \MessageBird\Wire\Model\AMBSuppression::class => \MessageBird\Wire\Normalizer\AMBSuppressionNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountList::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountListNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountCreate::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountCreateNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountUpdate::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountUpdateNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountSubmission::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountSubmissionNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountSubmissionReadinessAttachment::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountSubmissionReadinessAttachmentNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountSubmissionUseCasesAttachment::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountSubmissionUseCasesAttachmentNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountSubmissionVideoAttachment::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountSubmissionVideoAttachmentNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountSubmissionList::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountSubmissionListNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountSubmissionCreate::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountSubmissionCreateNormalizer::class,

        \MessageBird\Wire\Model\AMBEntryPoint::class => \MessageBird\Wire\Normalizer\AMBEntryPointNormalizer::class,

        \MessageBird\Wire\Model\AMBChannelSettings::class => \MessageBird\Wire\Normalizer\AMBChannelSettingsNormalizer::class,

        \MessageBird\Wire\Model\AMBChannelSettingsUpdate::class => \MessageBird\Wire\Normalizer\AMBChannelSettingsUpdateNormalizer::class,

        \MessageBird\Wire\Model\AMBRoutingRule::class => \MessageBird\Wire\Normalizer\AMBRoutingRuleNormalizer::class,

        \MessageBird\Wire\Model\AMBRoutingRuleList::class => \MessageBird\Wire\Normalizer\AMBRoutingRuleListNormalizer::class,

        \MessageBird\Wire\Model\AMBRoutingRuleCreate::class => \MessageBird\Wire\Normalizer\AMBRoutingRuleCreateNormalizer::class,

        \MessageBird\Wire\Model\AMBRoutingRuleUpdate::class => \MessageBird\Wire\Normalizer\AMBRoutingRuleUpdateNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeAttachment::class => \MessageBird\Wire\Normalizer\AMBNativeAttachmentNormalizer::class,

        \MessageBird\Wire\Model\AMBLinkPreviews::class => \MessageBird\Wire\Normalizer\AMBLinkPreviewsNormalizer::class,

        \MessageBird\Wire\Model\AMBText::class => \MessageBird\Wire\Normalizer\AMBTextNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeRichLinkImage::class => \MessageBird\Wire\Normalizer\AMBNativeRichLinkImageNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeRichLinkVideo::class => \MessageBird\Wire\Normalizer\AMBNativeRichLinkVideoNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeRichLinkAssets::class => \MessageBird\Wire\Normalizer\AMBNativeRichLinkAssetsNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeRichLinkData::class => \MessageBird\Wire\Normalizer\AMBNativeRichLinkDataNormalizer::class,

        \MessageBird\Wire\Model\AMBRichLinkConstruct::class => \MessageBird\Wire\Normalizer\AMBRichLinkConstructNormalizer::class,

        \MessageBird\Wire\Model\AMBRichLink::class => \MessageBird\Wire\Normalizer\AMBRichLinkNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageBubble::class => \MessageBird\Wire\Normalizer\AMBMessageBubbleNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeImage::class => \MessageBird\Wire\Normalizer\AMBNativeImageNormalizer::class,

        \MessageBird\Wire\Model\AMBQuickReplyItem::class => \MessageBird\Wire\Normalizer\AMBQuickReplyItemNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeQuickReply::class => \MessageBird\Wire\Normalizer\AMBNativeQuickReplyNormalizer::class,

        \MessageBird\Wire\Model\AMBListPickerItem::class => \MessageBird\Wire\Normalizer\AMBListPickerItemNormalizer::class,

        \MessageBird\Wire\Model\AMBListPickerSection::class => \MessageBird\Wire\Normalizer\AMBListPickerSectionNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeListPicker::class => \MessageBird\Wire\Normalizer\AMBNativeListPickerNormalizer::class,

        \MessageBird\Wire\Model\AMBLocation::class => \MessageBird\Wire\Normalizer\AMBLocationNormalizer::class,

        \MessageBird\Wire\Model\AMBTimeSlot::class => \MessageBird\Wire\Normalizer\AMBTimeSlotNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeEvent::class => \MessageBird\Wire\Normalizer\AMBNativeEventNormalizer::class,

        \MessageBird\Wire\Model\AMBFormSplash::class => \MessageBird\Wire\Normalizer\AMBFormSplashNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeFormData::class => \MessageBird\Wire\Normalizer\AMBNativeFormDataNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeDynamic::class => \MessageBird\Wire\Normalizer\AMBNativeDynamicNormalizer::class,

        \MessageBird\Wire\Model\AMBIMessageApp::class => \MessageBird\Wire\Normalizer\AMBIMessageAppNormalizer::class,

        \MessageBird\Wire\Model\AMBNativePayment::class => \MessageBird\Wire\Normalizer\AMBNativePaymentNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeAuthentication::class => \MessageBird\Wire\Normalizer\AMBNativeAuthenticationNormalizer::class,

        \MessageBird\Wire\Model\AMBInteractive::class => \MessageBird\Wire\Normalizer\AMBInteractiveNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeInboundImage::class => \MessageBird\Wire\Normalizer\AMBNativeInboundImageNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeInboundQuickReply::class => \MessageBird\Wire\Normalizer\AMBNativeInboundQuickReplyNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeInboundListPickerSection::class => \MessageBird\Wire\Normalizer\AMBNativeInboundListPickerSectionNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeInboundListPicker::class => \MessageBird\Wire\Normalizer\AMBNativeInboundListPickerNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeInboundEvent::class => \MessageBird\Wire\Normalizer\AMBNativeInboundEventNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundFormItem::class => \MessageBird\Wire\Normalizer\AMBInboundFormItemNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundFormSelection::class => \MessageBird\Wire\Normalizer\AMBInboundFormSelectionNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeInboundFormData::class => \MessageBird\Wire\Normalizer\AMBNativeInboundFormDataNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeInboundDynamic::class => \MessageBird\Wire\Normalizer\AMBNativeInboundDynamicNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeInboundPayment::class => \MessageBird\Wire\Normalizer\AMBNativeInboundPaymentNormalizer::class,

        \MessageBird\Wire\Model\AMBNativeInboundAuthentication::class => \MessageBird\Wire\Normalizer\AMBNativeInboundAuthenticationNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundIMessageApp::class => \MessageBird\Wire\Normalizer\AMBInboundIMessageAppNormalizer::class,

        \MessageBird\Wire\Model\AMBInteractiveReply::class => \MessageBird\Wire\Normalizer\AMBInteractiveReplyNormalizer::class,

        \MessageBird\Wire\Model\AMBMessagePart::class => \MessageBird\Wire\Normalizer\AMBMessagePartNormalizer::class,

        \MessageBird\Wire\Model\AMBError::class => \MessageBird\Wire\Normalizer\AMBErrorNormalizer::class,

        \MessageBird\Wire\Model\AMBMessage::class => \MessageBird\Wire\Normalizer\AMBMessageNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageText::class => \MessageBird\Wire\Normalizer\AMBMessageTextNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageRichLink::class => \MessageBird\Wire\Normalizer\AMBMessageRichLinkNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageInteractive::class => \MessageBird\Wire\Normalizer\AMBMessageInteractiveNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageInteractiveReply::class => \MessageBird\Wire\Normalizer\AMBMessageInteractiveReplyNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageList::class => \MessageBird\Wire\Normalizer\AMBMessageListNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateSend::class => \MessageBird\Wire\Normalizer\AMBTemplateSendNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageSendRequest::class => \MessageBird\Wire\Normalizer\AMBMessageSendRequestNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageSendRequestText::class => \MessageBird\Wire\Normalizer\AMBMessageSendRequestTextNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageSendRequestRichLink::class => \MessageBird\Wire\Normalizer\AMBMessageSendRequestRichLinkNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageSendRequestInteractive::class => \MessageBird\Wire\Normalizer\AMBMessageSendRequestInteractiveNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageSendRequestTemplate::class => \MessageBird\Wire\Normalizer\AMBMessageSendRequestTemplateNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageEvent::class => \MessageBird\Wire\Normalizer\AMBMessageEventNormalizer::class,

        \MessageBird\Wire\Model\AMBMessageEventList::class => \MessageBird\Wire\Normalizer\AMBMessageEventListNormalizer::class,

        \MessageBird\Wire\Model\AMBInvitationNotification::class => \MessageBird\Wire\Normalizer\AMBInvitationNotificationNormalizer::class,

        \MessageBird\Wire\Model\AMBInvitation::class => \MessageBird\Wire\Normalizer\AMBInvitationNormalizer::class,

        \MessageBird\Wire\Model\AMBInvitationList::class => \MessageBird\Wire\Normalizer\AMBInvitationListNormalizer::class,

        \MessageBird\Wire\Model\AMBInvitationCreate::class => \MessageBird\Wire\Normalizer\AMBInvitationCreateNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationRecipient::class => \MessageBird\Wire\Normalizer\AMBConversationRecipientNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationRouting::class => \MessageBird\Wire\Normalizer\AMBConversationRoutingNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationRoutingChange::class => \MessageBird\Wire\Normalizer\AMBConversationRoutingChangeNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationLastMessage::class => \MessageBird\Wire\Normalizer\AMBConversationLastMessageNormalizer::class,

        \MessageBird\Wire\Model\AMBVerifiedIdentity::class => \MessageBird\Wire\Normalizer\AMBVerifiedIdentityNormalizer::class,

        \MessageBird\Wire\Model\AMBAuthentication::class => \MessageBird\Wire\Normalizer\AMBAuthenticationNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationVerifiedIdentity::class => \MessageBird\Wire\Normalizer\AMBConversationVerifiedIdentityNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationAuthentication::class => \MessageBird\Wire\Normalizer\AMBConversationAuthenticationNormalizer::class,

        \MessageBird\Wire\Model\AMBConversation::class => \MessageBird\Wire\Normalizer\AMBConversationNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationList::class => \MessageBird\Wire\Normalizer\AMBConversationListNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationRoutingChangeDecision::class => \MessageBird\Wire\Normalizer\AMBConversationRoutingChangeDecisionNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationUpdate::class => \MessageBird\Wire\Normalizer\AMBConversationUpdateNormalizer::class,

        \MessageBird\Wire\Model\AMBAuthenticationTemplate::class => \MessageBird\Wire\Normalizer\AMBAuthenticationTemplateNormalizer::class,

        \MessageBird\Wire\Model\AMBAuthenticationCreate::class => \MessageBird\Wire\Normalizer\AMBAuthenticationCreateNormalizer::class,

        \MessageBird\Wire\Model\AMBAuthenticationCreateTemplate::class => \MessageBird\Wire\Normalizer\AMBAuthenticationCreateTemplateNormalizer::class,

        \MessageBird\Wire\Model\AMBPaymentLineItem::class => \MessageBird\Wire\Normalizer\AMBPaymentLineItemNormalizer::class,

        \MessageBird\Wire\Model\AMBPaymentShippingMethod::class => \MessageBird\Wire\Normalizer\AMBPaymentShippingMethodNormalizer::class,

        \MessageBird\Wire\Model\AMBPaymentCheckout::class => \MessageBird\Wire\Normalizer\AMBPaymentCheckoutNormalizer::class,

        \MessageBird\Wire\Model\AMBPaymentAddress::class => \MessageBird\Wire\Normalizer\AMBPaymentAddressNormalizer::class,

        \MessageBird\Wire\Model\AMBPayment::class => \MessageBird\Wire\Normalizer\AMBPaymentNormalizer::class,

        \MessageBird\Wire\Model\AMBPaymentShippingContact::class => \MessageBird\Wire\Normalizer\AMBPaymentShippingContactNormalizer::class,

        \MessageBird\Wire\Model\AMBPaymentBillingContact::class => \MessageBird\Wire\Normalizer\AMBPaymentBillingContactNormalizer::class,

        \MessageBird\Wire\Model\AMBPaymentLastError::class => \MessageBird\Wire\Normalizer\AMBPaymentLastErrorNormalizer::class,

        \MessageBird\Wire\Model\AMBPaymentList::class => \MessageBird\Wire\Normalizer\AMBPaymentListNormalizer::class,

        \MessageBird\Wire\Model\AMBPaymentTemplate::class => \MessageBird\Wire\Normalizer\AMBPaymentTemplateNormalizer::class,

        \MessageBird\Wire\Model\AMBPaymentCreate::class => \MessageBird\Wire\Normalizer\AMBPaymentCreateNormalizer::class,

        \MessageBird\Wire\Model\AMBPaymentCreateTemplate::class => \MessageBird\Wire\Normalizer\AMBPaymentCreateTemplateNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationTypingRequest::class => \MessageBird\Wire\Normalizer\AMBConversationTypingRequestNormalizer::class,

        \MessageBird\Wire\Model\AMBSuppressionList::class => \MessageBird\Wire\Normalizer\AMBSuppressionListNormalizer::class,

        \MessageBird\Wire\Model\AMBSuppressionCreate::class => \MessageBird\Wire\Normalizer\AMBSuppressionCreateNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsSeriesPeriod::class => \MessageBird\Wire\Normalizer\AMBStatsSeriesPeriodNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsResponse::class => \MessageBird\Wire\Normalizer\AMBStatsResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBBusinessAccountStatsPoint::class => \MessageBird\Wire\Normalizer\AMBBusinessAccountStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsByBusinessResponse::class => \MessageBird\Wire\Normalizer\AMBStatsByBusinessResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBIntentStatsPoint::class => \MessageBird\Wire\Normalizer\AMBIntentStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsByIntentResponse::class => \MessageBird\Wire\Normalizer\AMBStatsByIntentResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBGroupStatsPoint::class => \MessageBird\Wire\Normalizer\AMBGroupStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBStatsByGroupResponse::class => \MessageBird\Wire\Normalizer\AMBStatsByGroupResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundStatsResponse::class => \MessageBird\Wire\Normalizer\AMBInboundStatsResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundBusinessStatsPoint::class => \MessageBird\Wire\Normalizer\AMBInboundBusinessStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundStatsByBusinessResponse::class => \MessageBird\Wire\Normalizer\AMBInboundStatsByBusinessResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundIntentStatsPoint::class => \MessageBird\Wire\Normalizer\AMBInboundIntentStatsPointNormalizer::class,

        \MessageBird\Wire\Model\AMBInboundStatsByIntentResponse::class => \MessageBird\Wire\Normalizer\AMBInboundStatsByIntentResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationStatsResponse::class => \MessageBird\Wire\Normalizer\AMBConversationStatsResponseNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateLanguageState::class => \MessageBird\Wire\Normalizer\AMBTemplateLanguageStateNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateSummary::class => \MessageBird\Wire\Normalizer\AMBTemplateSummaryNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateList::class => \MessageBird\Wire\Normalizer\AMBTemplateListNormalizer::class,

        \MessageBird\Wire\Model\AMBSignInMessage::class => \MessageBird\Wire\Normalizer\AMBSignInMessageNormalizer::class,

        \MessageBird\Wire\Model\AMBApplePayReceivedMessage::class => \MessageBird\Wire\Normalizer\AMBApplePayReceivedMessageNormalizer::class,

        \MessageBird\Wire\Model\AMBApplePayReplyMessage::class => \MessageBird\Wire\Normalizer\AMBApplePayReplyMessageNormalizer::class,

        \MessageBird\Wire\Model\AMBApplePayMessage::class => \MessageBird\Wire\Normalizer\AMBApplePayMessageNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplate::class => \MessageBird\Wire\Normalizer\AMBTemplateNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateVersionSummary::class => \MessageBird\Wire\Normalizer\AMBTemplateVersionSummaryNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateVersionList::class => \MessageBird\Wire\Normalizer\AMBTemplateVersionListNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateVersionLanguage::class => \MessageBird\Wire\Normalizer\AMBTemplateVersionLanguageNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateVersionLanguageText::class => \MessageBird\Wire\Normalizer\AMBTemplateVersionLanguageTextNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateVersionLanguageRichLink::class => \MessageBird\Wire\Normalizer\AMBTemplateVersionLanguageRichLinkNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateVersionLanguageInteractive::class => \MessageBird\Wire\Normalizer\AMBTemplateVersionLanguageInteractiveNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateVersionLanguageSignIn::class => \MessageBird\Wire\Normalizer\AMBTemplateVersionLanguageSignInNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateVersionLanguageApplePay::class => \MessageBird\Wire\Normalizer\AMBTemplateVersionLanguageApplePayNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateVersion::class => \MessageBird\Wire\Normalizer\AMBTemplateVersionNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateLanguageSummary::class => \MessageBird\Wire\Normalizer\AMBTemplateLanguageSummaryNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateLanguageList::class => \MessageBird\Wire\Normalizer\AMBTemplateLanguageListNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateLanguage::class => \MessageBird\Wire\Normalizer\AMBTemplateLanguageNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateLanguageText::class => \MessageBird\Wire\Normalizer\AMBTemplateLanguageTextNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateLanguageRichLink::class => \MessageBird\Wire\Normalizer\AMBTemplateLanguageRichLinkNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateLanguageInteractive::class => \MessageBird\Wire\Normalizer\AMBTemplateLanguageInteractiveNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateLanguageSignIn::class => \MessageBird\Wire\Normalizer\AMBTemplateLanguageSignInNormalizer::class,

        \MessageBird\Wire\Model\AMBTemplateLanguageApplePay::class => \MessageBird\Wire\Normalizer\AMBTemplateLanguageApplePayNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppBusinessPortfolio::class => \MessageBird\Wire\Normalizer\WhatsAppBusinessPortfolioNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppBusinessAccountBan::class => \MessageBird\Wire\Normalizer\WhatsAppBusinessAccountBanNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMetaHealthError::class => \MessageBird\Wire\Normalizer\WhatsAppMetaHealthErrorNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMetaHealthEntity::class => \MessageBird\Wire\Normalizer\WhatsAppMetaHealthEntityNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMetaHealthStatus::class => \MessageBird\Wire\Normalizer\WhatsAppMetaHealthStatusNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppBusinessAccount::class => \MessageBird\Wire\Normalizer\WhatsAppBusinessAccountNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppBusinessAccountPortfolio::class => \MessageBird\Wire\Normalizer\WhatsAppBusinessAccountPortfolioNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppBusinessAccountMetaHealthStatus::class => \MessageBird\Wire\Normalizer\WhatsAppBusinessAccountMetaHealthStatusNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppBusinessAccountList::class => \MessageBird\Wire\Normalizer\WhatsAppBusinessAccountListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReachEstimateRow::class => \MessageBird\Wire\Normalizer\WhatsAppReachEstimateRowNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppReachEstimate::class => \MessageBird\Wire\Normalizer\WhatsAppReachEstimateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppSuppression::class => \MessageBird\Wire\Normalizer\WhatsAppSuppressionNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppSuppressionList::class => \MessageBird\Wire\Normalizer\WhatsAppSuppressionListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppSuppressionCreate::class => \MessageBird\Wire\Normalizer\WhatsAppSuppressionCreateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppKeywordRule::class => \MessageBird\Wire\Normalizer\WhatsAppKeywordRuleNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppKeywordRuleList::class => \MessageBird\Wire\Normalizer\WhatsAppKeywordRuleListNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppKeywordRuleCreate::class => \MessageBird\Wire\Normalizer\WhatsAppKeywordRuleCreateNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppKeywordRuleUpdate::class => \MessageBird\Wire\Normalizer\WhatsAppKeywordRuleUpdateNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsWeighting::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsWeightingNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsMeasurement::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsMeasurementNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsFreshness::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsFreshnessNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsWindow::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsWindowNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsComparedTo::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsComparedToNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsPlacementCounts::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsPlacementCountsNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsPlacementDeltaPts::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsPlacementDeltaPtsNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsPlacementSummary::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsPlacementSummaryNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsPlacementSummaryRawCounts::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsPlacementSummaryRawCountsNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsPlacementProvider::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsPlacementProviderNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsPlacementProviders::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsPlacementProvidersNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsPlacementSeriesPoint::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsPlacementSeriesPointNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsPlacementSeries::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsPlacementSeriesNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsGmailTabCategory::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsGmailTabCategoryNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsGmailTabs::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsGmailTabsNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsPlacementIpDetail::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsPlacementIpDetailNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsPlacementIpDetails::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsPlacementIpDetailsNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsPlacement::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsPlacementNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsAuthPassRate::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsAuthPassRateNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsDmarc::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsDmarcNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsAuthSource::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsAuthSourceNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsAuthSources::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsAuthSourcesNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsAuthentication::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsAuthenticationNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsComplaintPeak::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsComplaintPeakNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsComplaintRate::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsComplaintRateNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsComplaintSeriesPoint::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsComplaintSeriesPointNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsComplaintSeries::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsComplaintSeriesNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsComplaints::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsComplaintsNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSpamTrapTypeCount::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSpamTrapTypeCountNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSpamTrapSourceCount::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSpamTrapSourceCountNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSpamTrapHit::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSpamTrapHitNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSpamTrapHits::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSpamTrapHitsNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSpamTraps::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSpamTrapsNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsBlocklistListing::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsBlocklistListingNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsBlocklistTarget::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsBlocklistTargetNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsBlocklists::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsBlocklistsNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsIndustryBenchmark::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsIndustryBenchmarkNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsIndustryBenchmarkIndustry::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsIndustryBenchmarkIndustryNormalizer::class,

        \MessageBird\Wire\Model\AutomaticSeedingSettings::class => \MessageBird\Wire\Normalizer\AutomaticSeedingSettingsNormalizer::class,

        \MessageBird\Wire\Model\AutomaticSeedingSettingsUpdate::class => \MessageBird\Wire\Normalizer\AutomaticSeedingSettingsUpdateNormalizer::class,

        \MessageBird\Wire\Model\AutomaticSeedingRotate::class => \MessageBird\Wire\Normalizer\AutomaticSeedingRotateNormalizer::class,

        \MessageBird\Wire\Model\AutomaticSeedingProgress::class => \MessageBird\Wire\Normalizer\AutomaticSeedingProgressNormalizer::class,

        \MessageBird\Wire\Model\AutomaticSeedingIssue::class => \MessageBird\Wire\Normalizer\AutomaticSeedingIssueNormalizer::class,

        \MessageBird\Wire\Model\AutomaticSeedingRun::class => \MessageBird\Wire\Normalizer\AutomaticSeedingRunNormalizer::class,

        \MessageBird\Wire\Model\AutomaticSeedingRunList::class => \MessageBird\Wire\Normalizer\AutomaticSeedingRunListNormalizer::class,

        \MessageBird\Wire\Model\AutomaticSeedingSourceObservation::class => \MessageBird\Wire\Normalizer\AutomaticSeedingSourceObservationNormalizer::class,

        \MessageBird\Wire\Model\AutomaticSeedingSourceList::class => \MessageBird\Wire\Normalizer\AutomaticSeedingSourceListNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTestRow::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestRowNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTestList::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestListNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsGmailCategory::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsGmailCategoryNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTestProvider::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestProviderNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedSpamConcentration::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedSpamConcentrationNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTestProviders::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestProvidersNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTestAuth::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestAuthNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedEngagementSplitRow::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedEngagementSplitRowNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedEngagementSplit::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedEngagementSplitNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTestDetail::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestDetailNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTestQuota::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestQuotaNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTests::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestsNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTestCreate::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestCreateNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedAddress::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedAddressNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTestRegistration::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestRegistrationNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedListTypeOption::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedListTypeOptionNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedRegionOption::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedRegionOptionNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedEngagementProfileOption::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedEngagementProfileOptionNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTestConfiguration::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestConfigurationNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedProviderCoverage::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedProviderCoverageNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTestCoverage::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestCoverageNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsSeedTest::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsSeedTestNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsDomain::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsDomainNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsDomains::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsDomainsNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsDomainUpdate::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsDomainUpdateNormalizer::class,

        \MessageBird\Wire\Model\EmailInboxInsightsDomainMonitoringResult::class => \MessageBird\Wire\Normalizer\EmailInboxInsightsDomainMonitoringResultNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsSeriesPeriod::class => \MessageBird\Wire\Normalizer\EmailStatsSeriesPeriodNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsResponse::class => \MessageBird\Wire\Normalizer\EmailStatsResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryBrandFilter::class => \MessageBird\Wire\Normalizer\EmailStatsQueryBrandFilterNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryStringFilter::class => \MessageBird\Wire\Normalizer\EmailStatsQueryStringFilterNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryCategoryFilter::class => \MessageBird\Wire\Normalizer\EmailStatsQueryCategoryFilterNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryTemplateFilter::class => \MessageBird\Wire\Normalizer\EmailStatsQueryTemplateFilterNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryTagFilter::class => \MessageBird\Wire\Normalizer\EmailStatsQueryTagFilterNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryIPPoolFilter::class => \MessageBird\Wire\Normalizer\EmailStatsQueryIPPoolFilterNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryBroadcastFilter::class => \MessageBird\Wire\Normalizer\EmailStatsQueryBroadcastFilterNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryFilters::class => \MessageBird\Wire\Normalizer\EmailStatsQueryFiltersNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryRequest::class => \MessageBird\Wire\Normalizer\EmailStatsQueryRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryDimensions::class => \MessageBird\Wire\Normalizer\EmailStatsQueryDimensionsNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryMetrics::class => \MessageBird\Wire\Normalizer\EmailStatsQueryMetricsNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryPoint::class => \MessageBird\Wire\Normalizer\EmailStatsQueryPointNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryGroup::class => \MessageBird\Wire\Normalizer\EmailStatsQueryGroupNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryPeriod::class => \MessageBird\Wire\Normalizer\EmailStatsQueryPeriodNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsQueryResponse::class => \MessageBird\Wire\Normalizer\EmailStatsQueryResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailSendingIpStatsPoint::class => \MessageBird\Wire\Normalizer\EmailSendingIpStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailSendingIpStatsPointDelivery::class => \MessageBird\Wire\Normalizer\EmailSendingIpStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailSendingIpStatsPointLatency::class => \MessageBird\Wire\Normalizer\EmailSendingIpStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsBySendingIpResponse::class => \MessageBird\Wire\Normalizer\EmailStatsBySendingIpResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailSendingDomainStatsPoint::class => \MessageBird\Wire\Normalizer\EmailSendingDomainStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailSendingDomainStatsPointDelivery::class => \MessageBird\Wire\Normalizer\EmailSendingDomainStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailSendingDomainStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailSendingDomainStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailSendingDomainStatsPointLatency::class => \MessageBird\Wire\Normalizer\EmailSendingDomainStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsBySendingDomainResponse::class => \MessageBird\Wire\Normalizer\EmailStatsBySendingDomainResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailCategoryStatsPoint::class => \MessageBird\Wire\Normalizer\EmailCategoryStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailCategoryStatsPointDelivery::class => \MessageBird\Wire\Normalizer\EmailCategoryStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailCategoryStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailCategoryStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailCategoryStatsPointLatency::class => \MessageBird\Wire\Normalizer\EmailCategoryStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsByCategoryResponse::class => \MessageBird\Wire\Normalizer\EmailStatsByCategoryResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxProviderRegionStatsPoint::class => \MessageBird\Wire\Normalizer\EmailMailboxProviderRegionStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxProviderRegionStatsPointDelivery::class => \MessageBird\Wire\Normalizer\EmailMailboxProviderRegionStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxProviderRegionStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailMailboxProviderRegionStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxProviderRegionStatsPointLatency::class => \MessageBird\Wire\Normalizer\EmailMailboxProviderRegionStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsByMailboxProviderRegionResponse::class => \MessageBird\Wire\Normalizer\EmailStatsByMailboxProviderRegionResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateStatsPoint::class => \MessageBird\Wire\Normalizer\EmailTemplateStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateStatsPointDelivery::class => \MessageBird\Wire\Normalizer\EmailTemplateStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailTemplateStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateStatsPointLatency::class => \MessageBird\Wire\Normalizer\EmailTemplateStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsByTemplateResponse::class => \MessageBird\Wire\Normalizer\EmailStatsByTemplateResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailEngagementCounts::class => \MessageBird\Wire\Normalizer\EmailEngagementCountsNormalizer::class,

        \MessageBird\Wire\Model\EmailLocationStatsPoint::class => \MessageBird\Wire\Normalizer\EmailLocationStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailLocationStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailLocationStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsByLocationResponse::class => \MessageBird\Wire\Normalizer\EmailStatsByLocationResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailClientStatsPoint::class => \MessageBird\Wire\Normalizer\EmailClientStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailClientStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailClientStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsByClientResponse::class => \MessageBird\Wire\Normalizer\EmailStatsByClientResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastStatsPoint::class => \MessageBird\Wire\Normalizer\EmailBroadcastStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastStatsPointDelivery::class => \MessageBird\Wire\Normalizer\EmailBroadcastStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailBroadcastStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailBroadcastStatsPointLatency::class => \MessageBird\Wire\Normalizer\EmailBroadcastStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsByBroadcastResponse::class => \MessageBird\Wire\Normalizer\EmailStatsByBroadcastResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsBrandPeriod::class => \MessageBird\Wire\Normalizer\EmailStatsBrandPeriodNormalizer::class,

        \MessageBird\Wire\Model\EmailBrandStatsPoint::class => \MessageBird\Wire\Normalizer\EmailBrandStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailBrandStatsPointDelivery::class => \MessageBird\Wire\Normalizer\EmailBrandStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EmailBrandStatsPointEngagement::class => \MessageBird\Wire\Normalizer\EmailBrandStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\EmailBrandStatsPointLatency::class => \MessageBird\Wire\Normalizer\EmailBrandStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsByBrandResponse::class => \MessageBird\Wire\Normalizer\EmailStatsByBrandResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailUnsubscribeScopeStatsPoint::class => \MessageBird\Wire\Normalizer\EmailUnsubscribeScopeStatsPointNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsUnsubscribesResponse::class => \MessageBird\Wire\Normalizer\EmailStatsUnsubscribesResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailHealthSignalThresholds::class => \MessageBird\Wire\Normalizer\EmailHealthSignalThresholdsNormalizer::class,

        \MessageBird\Wire\Model\EmailHealthSignal::class => \MessageBird\Wire\Normalizer\EmailHealthSignalNormalizer::class,

        \MessageBird\Wire\Model\EmailHealth::class => \MessageBird\Wire\Normalizer\EmailHealthNormalizer::class,

        \MessageBird\Wire\Model\DomainSettings::class => \MessageBird\Wire\Normalizer\DomainSettingsNormalizer::class,

        \MessageBird\Wire\Model\DomainDKIM::class => \MessageBird\Wire\Normalizer\DomainDKIMNormalizer::class,

        \MessageBird\Wire\Model\DomainCapabilityPending::class => \MessageBird\Wire\Normalizer\DomainCapabilityPendingNormalizer::class,

        \MessageBird\Wire\Model\DomainCapability::class => \MessageBird\Wire\Normalizer\DomainCapabilityNormalizer::class,

        \MessageBird\Wire\Model\DomainCapabilities::class => \MessageBird\Wire\Normalizer\DomainCapabilitiesNormalizer::class,

        \MessageBird\Wire\Model\DomainReceiving::class => \MessageBird\Wire\Normalizer\DomainReceivingNormalizer::class,

        \MessageBird\Wire\Model\DNSRecord::class => \MessageBird\Wire\Normalizer\DNSRecordNormalizer::class,

        \MessageBird\Wire\Model\Domain::class => \MessageBird\Wire\Normalizer\DomainNormalizer::class,

        \MessageBird\Wire\Model\DomainList::class => \MessageBird\Wire\Normalizer\DomainListNormalizer::class,

        \MessageBird\Wire\Model\DomainReturnPathConfig::class => \MessageBird\Wire\Normalizer\DomainReturnPathConfigNormalizer::class,

        \MessageBird\Wire\Model\DomainTrackingConfig::class => \MessageBird\Wire\Normalizer\DomainTrackingConfigNormalizer::class,

        \MessageBird\Wire\Model\DomainDKIMConfig::class => \MessageBird\Wire\Normalizer\DomainDKIMConfigNormalizer::class,

        \MessageBird\Wire\Model\DomainCreate::class => \MessageBird\Wire\Normalizer\DomainCreateNormalizer::class,

        \MessageBird\Wire\Model\DomainInboundConfig::class => \MessageBird\Wire\Normalizer\DomainInboundConfigNormalizer::class,

        \MessageBird\Wire\Model\DomainUpdate::class => \MessageBird\Wire\Normalizer\DomainUpdateNormalizer::class,

        \MessageBird\Wire\Model\DomainUpdateTracking::class => \MessageBird\Wire\Normalizer\DomainUpdateTrackingNormalizer::class,

        \MessageBird\Wire\Model\DomainEvent::class => \MessageBird\Wire\Normalizer\DomainEventNormalizer::class,

        \MessageBird\Wire\Model\DomainEventList::class => \MessageBird\Wire\Normalizer\DomainEventListNormalizer::class,

        \MessageBird\Wire\Model\ShareDomainDnsRequest::class => \MessageBird\Wire\Normalizer\ShareDomainDnsRequestNormalizer::class,

        \MessageBird\Wire\Model\SuppressionScope::class => \MessageBird\Wire\Normalizer\SuppressionScopeNormalizer::class,

        \MessageBird\Wire\Model\Suppression::class => \MessageBird\Wire\Normalizer\SuppressionNormalizer::class,

        \MessageBird\Wire\Model\SuppressionList::class => \MessageBird\Wire\Normalizer\SuppressionListNormalizer::class,

        \MessageBird\Wire\Model\SuppressionCreate::class => \MessageBird\Wire\Normalizer\SuppressionCreateNormalizer::class,

        \MessageBird\Wire\Model\EmailTopic::class => \MessageBird\Wire\Normalizer\EmailTopicNormalizer::class,

        \MessageBird\Wire\Model\EmailTopicList::class => \MessageBird\Wire\Normalizer\EmailTopicListNormalizer::class,

        \MessageBird\Wire\Model\EmailTopicCreate::class => \MessageBird\Wire\Normalizer\EmailTopicCreateNormalizer::class,

        \MessageBird\Wire\Model\EmailTopicUpdate::class => \MessageBird\Wire\Normalizer\EmailTopicUpdateNormalizer::class,

        \MessageBird\Wire\Model\EmailTopicRecipientCheckRequest::class => \MessageBird\Wire\Normalizer\EmailTopicRecipientCheckRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailTopicRecipientCheckResponse::class => \MessageBird\Wire\Normalizer\EmailTopicRecipientCheckResponseNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitivePeriod::class => \MessageBird\Wire\Normalizer\EmailCompetitivePeriodNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveWatchlistSummary::class => \MessageBird\Wire\Normalizer\EmailCompetitiveWatchlistSummaryNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveWatchlistRowProvenance::class => \MessageBird\Wire\Normalizer\EmailCompetitiveWatchlistRowProvenanceNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveRental::class => \MessageBird\Wire\Normalizer\EmailCompetitiveRentalNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveWatchlistRow::class => \MessageBird\Wire\Normalizer\EmailCompetitiveWatchlistRowNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveWatchlistRowLastCampaign::class => \MessageBird\Wire\Normalizer\EmailCompetitiveWatchlistRowLastCampaignNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveWatchlistRowRental::class => \MessageBird\Wire\Normalizer\EmailCompetitiveWatchlistRowRentalNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveWatchlistBrand::class => \MessageBird\Wire\Normalizer\EmailCompetitiveWatchlistBrandNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveCost::class => \MessageBird\Wire\Normalizer\EmailCompetitiveCostNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveWatchlist::class => \MessageBird\Wire\Normalizer\EmailCompetitiveWatchlistNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveNotableEvidence::class => \MessageBird\Wire\Normalizer\EmailCompetitiveNotableEvidenceNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveCampaign::class => \MessageBird\Wire\Normalizer\EmailCompetitiveCampaignNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveNotableCampaign::class => \MessageBird\Wire\Normalizer\EmailCompetitiveNotableCampaignNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveNotableCampaignClaim::class => \MessageBird\Wire\Normalizer\EmailCompetitiveNotableCampaignClaimNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveNotableFeed::class => \MessageBird\Wire\Normalizer\EmailCompetitiveNotableFeedNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveWatchlistBrandCreate::class => \MessageBird\Wire\Normalizer\EmailCompetitiveWatchlistBrandCreateNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveProviderPlacement::class => \MessageBird\Wire\Normalizer\EmailCompetitiveProviderPlacementNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveBrandProfile::class => \MessageBird\Wire\Normalizer\EmailCompetitiveBrandProfileNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveCampaignFeed::class => \MessageBird\Wire\Normalizer\EmailCompetitiveCampaignFeedNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveCampaignDetail::class => \MessageBird\Wire\Normalizer\EmailCompetitiveCampaignDetailNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveSendTimeCell::class => \MessageBird\Wire\Normalizer\EmailCompetitiveSendTimeCellNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveSendTimeGrid::class => \MessageBird\Wire\Normalizer\EmailCompetitiveSendTimeGridNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveSendTimeGridPeakSendWindow::class => \MessageBird\Wire\Normalizer\EmailCompetitiveSendTimeGridPeakSendWindowNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveBrandMatch::class => \MessageBird\Wire\Normalizer\EmailCompetitiveBrandMatchNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveBrandSearchResults::class => \MessageBird\Wire\Normalizer\EmailCompetitiveBrandSearchResultsNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveVolumePoint::class => \MessageBird\Wire\Normalizer\EmailCompetitiveVolumePointNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveBrandSeries::class => \MessageBird\Wire\Normalizer\EmailCompetitiveBrandSeriesNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveVolumeSeries::class => \MessageBird\Wire\Normalizer\EmailCompetitiveVolumeSeriesNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitivePricingEstimatePrice::class => \MessageBird\Wire\Normalizer\EmailCompetitivePricingEstimatePriceNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitivePricingEstimate::class => \MessageBird\Wire\Normalizer\EmailCompetitivePricingEstimateNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExcludedDomain::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExcludedDomainNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveCompanyBrand::class => \MessageBird\Wire\Normalizer\EmailCompetitiveCompanyBrandNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveDeclaration::class => \MessageBird\Wire\Normalizer\EmailCompetitiveDeclarationNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveDeclarationUpdate::class => \MessageBird\Wire\Normalizer\EmailCompetitiveDeclarationUpdateNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestion::class => \MessageBird\Wire\Normalizer\EmailCompetitiveDeclarationSuggestionNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestions::class => \MessageBird\Wire\Normalizer\EmailCompetitiveDeclarationSuggestionsNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreBrandRef::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreBrandRefNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreCompanyRef::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreCompanyRefNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreEspRef::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreEspRefNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreIndustryRef::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreIndustryRefNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreEntities::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreEntitiesNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreBrandDomain::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreBrandDomainNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreBrand::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreBrandNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreBrandList::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreBrandListNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExplorePeriod::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExplorePeriodNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreVolumeTotal::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreVolumeTotalNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreVolumeBucket::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreVolumeBucketNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreVolume::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreVolumeNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExplorePlacementRow::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExplorePlacementRowNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExplorePlacement::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExplorePlacementNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreCadence::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreCadenceNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreReadRate::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreReadRateNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreEsp::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreEspNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreMeasures::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreMeasuresNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreCampaign::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreCampaignNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreCampaignList::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreCampaignListNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreAudienceRow::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreAudienceRowNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreOverlap::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreOverlapNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreCompetingAudiences::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreCompetingAudiencesNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreResearchRequest::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreResearchRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreResearchBrand::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreResearchBrandNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreResearchRow::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreResearchRowNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreDomainResearch::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreDomainResearchNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreCampaignSearchList::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreCampaignSearchListNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreCampaignDetail::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreCampaignDetailNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExplorationTarget::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExplorationTargetNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploration::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExplorationNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreEstimate::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreEstimateNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreEstimateRequest::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreEstimateRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreIpPlacementRow::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreIpPlacementRowNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreIpSampleCampaign::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreIpSampleCampaignNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreIp::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreIpNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreIpRangeTotal::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreIpRangeTotalNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreIpRow::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreIpRowNormalizer::class,

        \MessageBird\Wire\Model\EmailCompetitiveExploreIpRangeScan::class => \MessageBird\Wire\Normalizer\EmailCompetitiveExploreIpRangeScanNormalizer::class,

        \MessageBird\Wire\Model\EmailBlock::class => \MessageBird\Wire\Normalizer\EmailBlockNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockList::class => \MessageBird\Wire\Normalizer\EmailBlockListNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockFragment::class => \MessageBird\Wire\Normalizer\EmailBlockFragmentNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockCreate::class => \MessageBird\Wire\Normalizer\EmailBlockCreateNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockFragmentValidationRequest::class => \MessageBird\Wire\Normalizer\EmailBlockFragmentValidationRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockFragmentValidation::class => \MessageBird\Wire\Normalizer\EmailBlockFragmentValidationNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockUpdate::class => \MessageBird\Wire\Normalizer\EmailBlockUpdateNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockDuplicate::class => \MessageBird\Wire\Normalizer\EmailBlockDuplicateNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockPublishLanguage::class => \MessageBird\Wire\Normalizer\EmailBlockPublishLanguageNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockPublish::class => \MessageBird\Wire\Normalizer\EmailBlockPublishNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockSubmissionLanguage::class => \MessageBird\Wire\Normalizer\EmailBlockSubmissionLanguageNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockPublishedRevision::class => \MessageBird\Wire\Normalizer\EmailBlockPublishedRevisionNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockSubmission::class => \MessageBird\Wire\Normalizer\EmailBlockSubmissionNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockLanguageSummary::class => \MessageBird\Wire\Normalizer\EmailBlockLanguageSummaryNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockLanguageList::class => \MessageBird\Wire\Normalizer\EmailBlockLanguageListNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockLanguage::class => \MessageBird\Wire\Normalizer\EmailBlockLanguageNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockLanguageUpsert::class => \MessageBird\Wire\Normalizer\EmailBlockLanguageUpsertNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockRevisionSummary::class => \MessageBird\Wire\Normalizer\EmailBlockRevisionSummaryNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockRevisionList::class => \MessageBird\Wire\Normalizer\EmailBlockRevisionListNormalizer::class,

        \MessageBird\Wire\Model\EmailBlockRevision::class => \MessageBird\Wire\Normalizer\EmailBlockRevisionNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateLanguageState::class => \MessageBird\Wire\Normalizer\EmailTemplateLanguageStateNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateSummary::class => \MessageBird\Wire\Normalizer\EmailTemplateSummaryNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateList::class => \MessageBird\Wire\Normalizer\EmailTemplateListNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateSharedBlockBinding::class => \MessageBird\Wire\Normalizer\EmailTemplateSharedBlockBindingNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateSharedBlocks::class => \MessageBird\Wire\Normalizer\EmailTemplateSharedBlocksNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateLanguageContent::class => \MessageBird\Wire\Normalizer\EmailTemplateLanguageContentNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateLanguageContentSharedBlocks::class => \MessageBird\Wire\Normalizer\EmailTemplateLanguageContentSharedBlocksNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateCreate::class => \MessageBird\Wire\Normalizer\EmailTemplateCreateNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplate::class => \MessageBird\Wire\Normalizer\EmailTemplateNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplatePreviewContent::class => \MessageBird\Wire\Normalizer\EmailTemplatePreviewContentNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateUpdate::class => \MessageBird\Wire\Normalizer\EmailTemplateUpdateNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateDuplicate::class => \MessageBird\Wire\Normalizer\EmailTemplateDuplicateNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateUseConstraint::class => \MessageBird\Wire\Normalizer\EmailTemplateUseConstraintNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateParameter::class => \MessageBird\Wire\Normalizer\EmailTemplateParameterNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateVariable::class => \MessageBird\Wire\Normalizer\EmailTemplateVariableNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateParameters::class => \MessageBird\Wire\Normalizer\EmailTemplateParametersNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplatePreviewRequest::class => \MessageBird\Wire\Normalizer\EmailTemplatePreviewRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplatePreviewRequestContent::class => \MessageBird\Wire\Normalizer\EmailTemplatePreviewRequestContentNormalizer::class,

        \MessageBird\Wire\Model\EmailClientSupport::class => \MessageBird\Wire\Normalizer\EmailClientSupportNormalizer::class,

        \MessageBird\Wire\Model\EmailCompatibilityFinding::class => \MessageBird\Wire\Normalizer\EmailCompatibilityFindingNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplatePreview::class => \MessageBird\Wire\Normalizer\EmailTemplatePreviewNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateVersionSummary::class => \MessageBird\Wire\Normalizer\EmailTemplateVersionSummaryNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateVersionSummaryUpdatedBy::class => \MessageBird\Wire\Normalizer\EmailTemplateVersionSummaryUpdatedByNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateVersionList::class => \MessageBird\Wire\Normalizer\EmailTemplateVersionListNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateBroadcastSummary::class => \MessageBird\Wire\Normalizer\EmailTemplateBroadcastSummaryNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateBroadcastList::class => \MessageBird\Wire\Normalizer\EmailTemplateBroadcastListNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateVersion::class => \MessageBird\Wire\Normalizer\EmailTemplateVersionNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateVersionUpdatedBy::class => \MessageBird\Wire\Normalizer\EmailTemplateVersionUpdatedByNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateLanguageSummary::class => \MessageBird\Wire\Normalizer\EmailTemplateLanguageSummaryNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateLanguageList::class => \MessageBird\Wire\Normalizer\EmailTemplateLanguageListNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateLanguage::class => \MessageBird\Wire\Normalizer\EmailTemplateLanguageNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateLanguageUpsert::class => \MessageBird\Wire\Normalizer\EmailTemplateLanguageUpsertNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateLanguageUpsertSharedBlocks::class => \MessageBird\Wire\Normalizer\EmailTemplateLanguageUpsertSharedBlocksNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateLanguageSaved::class => \MessageBird\Wire\Normalizer\EmailTemplateLanguageSavedNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateLanguageSavedSharedBlocks::class => \MessageBird\Wire\Normalizer\EmailTemplateLanguageSavedSharedBlocksNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateLanguageUpdate::class => \MessageBird\Wire\Normalizer\EmailTemplateLanguageUpdateNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateRollback::class => \MessageBird\Wire\Normalizer\EmailTemplateRollbackNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateSubmit::class => \MessageBird\Wire\Normalizer\EmailTemplateSubmitNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateSubmitProblem::class => \MessageBird\Wire\Normalizer\EmailTemplateSubmitProblemNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateSubmitResult::class => \MessageBird\Wire\Normalizer\EmailTemplateSubmitResultNormalizer::class,

        \MessageBird\Wire\Model\EmailTemplateSubmitResultVersion::class => \MessageBird\Wire\Normalizer\EmailTemplateSubmitResultVersionNormalizer::class,

        \MessageBird\Wire\Model\MailboxOwner::class => \MessageBird\Wire\Normalizer\MailboxOwnerNormalizer::class,

        \MessageBird\Wire\Model\Mailbox::class => \MessageBird\Wire\Normalizer\MailboxNormalizer::class,

        \MessageBird\Wire\Model\MailboxList::class => \MessageBird\Wire\Normalizer\MailboxListNormalizer::class,

        \MessageBird\Wire\Model\MailboxCreate::class => \MessageBird\Wire\Normalizer\MailboxCreateNormalizer::class,

        \MessageBird\Wire\Model\MailboxUpdate::class => \MessageBird\Wire\Normalizer\MailboxUpdateNormalizer::class,

        \MessageBird\Wire\Model\MailboxStatsSummary::class => \MessageBird\Wire\Normalizer\MailboxStatsSummaryNormalizer::class,

        \MessageBird\Wire\Model\MailboxStatsSummaryDelivery::class => \MessageBird\Wire\Normalizer\MailboxStatsSummaryDeliveryNormalizer::class,

        \MessageBird\Wire\Model\MailboxStatsSummaryEngagement::class => \MessageBird\Wire\Normalizer\MailboxStatsSummaryEngagementNormalizer::class,

        \MessageBird\Wire\Model\MailboxStatsSummaryLatency::class => \MessageBird\Wire\Normalizer\MailboxStatsSummaryLatencyNormalizer::class,

        \MessageBird\Wire\Model\MailboxStatsPoint::class => \MessageBird\Wire\Normalizer\MailboxStatsPointNormalizer::class,

        \MessageBird\Wire\Model\MailboxStatsPointDelivery::class => \MessageBird\Wire\Normalizer\MailboxStatsPointDeliveryNormalizer::class,

        \MessageBird\Wire\Model\MailboxStatsPointEngagement::class => \MessageBird\Wire\Normalizer\MailboxStatsPointEngagementNormalizer::class,

        \MessageBird\Wire\Model\MailboxStatsPointLatency::class => \MessageBird\Wire\Normalizer\MailboxStatsPointLatencyNormalizer::class,

        \MessageBird\Wire\Model\MailboxStatsResponse::class => \MessageBird\Wire\Normalizer\MailboxStatsResponseNormalizer::class,

        \MessageBird\Wire\Model\ReceiveRule::class => \MessageBird\Wire\Normalizer\ReceiveRuleNormalizer::class,

        \MessageBird\Wire\Model\ReceiveRuleList::class => \MessageBird\Wire\Normalizer\ReceiveRuleListNormalizer::class,

        \MessageBird\Wire\Model\ReceiveRuleCreate::class => \MessageBird\Wire\Normalizer\ReceiveRuleCreateNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadParticipantName::class => \MessageBird\Wire\Normalizer\EmailThreadParticipantNameNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadHighlights::class => \MessageBird\Wire\Normalizer\EmailThreadHighlightsNormalizer::class,

        \MessageBird\Wire\Model\EmailThread::class => \MessageBird\Wire\Normalizer\EmailThreadNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadList::class => \MessageBird\Wire\Normalizer\EmailThreadListNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadLabelsUpdate::class => \MessageBird\Wire\Normalizer\EmailThreadLabelsUpdateNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadUpdateRequest::class => \MessageBird\Wire\Normalizer\EmailThreadUpdateRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadMessageRecipient::class => \MessageBird\Wire\Normalizer\EmailThreadMessageRecipientNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadMessageAttachment::class => \MessageBird\Wire\Normalizer\EmailThreadMessageAttachmentNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadMessageSource::class => \MessageBird\Wire\Normalizer\EmailThreadMessageSourceNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadMessage::class => \MessageBird\Wire\Normalizer\EmailThreadMessageNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadMessageList::class => \MessageBird\Wire\Normalizer\EmailThreadMessageListNormalizer::class,

        \MessageBird\Wire\Model\EmailLabelsUpdate::class => \MessageBird\Wire\Normalizer\EmailLabelsUpdateNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadMessageUpdateRequest::class => \MessageBird\Wire\Normalizer\EmailThreadMessageUpdateRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadMessageBody::class => \MessageBird\Wire\Normalizer\EmailThreadMessageBodyNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadMessageAttachmentList::class => \MessageBird\Wire\Normalizer\EmailThreadMessageAttachmentListNormalizer::class,

        \MessageBird\Wire\Model\EmailThreadMessageReplyRequest::class => \MessageBird\Wire\Normalizer\EmailThreadMessageReplyRequestNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxScheduledMessage::class => \MessageBird\Wire\Normalizer\EmailMailboxScheduledMessageNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxScheduledMessageList::class => \MessageBird\Wire\Normalizer\EmailMailboxScheduledMessageListNormalizer::class,

        \MessageBird\Wire\Model\EmailMailboxComposeRequest::class => \MessageBird\Wire\Normalizer\EmailMailboxComposeRequestNormalizer::class,

        \MessageBird\Wire\Model\WebhookFilter::class => \MessageBird\Wire\Normalizer\WebhookFilterNormalizer::class,

        \MessageBird\Wire\Model\WebhookEndpoint::class => \MessageBird\Wire\Normalizer\WebhookEndpointNormalizer::class,

        \MessageBird\Wire\Model\WebhookEndpointFilter::class => \MessageBird\Wire\Normalizer\WebhookEndpointFilterNormalizer::class,

        \MessageBird\Wire\Model\WebhookEndpointList::class => \MessageBird\Wire\Normalizer\WebhookEndpointListNormalizer::class,

        \MessageBird\Wire\Model\WebhookEndpointCreate::class => \MessageBird\Wire\Normalizer\WebhookEndpointCreateNormalizer::class,

        \MessageBird\Wire\Model\WebhookEndpointCreated::class => \MessageBird\Wire\Normalizer\WebhookEndpointCreatedNormalizer::class,

        \MessageBird\Wire\Model\WebhookConnectorSetupUpdate::class => \MessageBird\Wire\Normalizer\WebhookConnectorSetupUpdateNormalizer::class,

        \MessageBird\Wire\Model\WebhookConnectorSetupUpdateCredentials::class => \MessageBird\Wire\Normalizer\WebhookConnectorSetupUpdateCredentialsNormalizer::class,

        \MessageBird\Wire\Model\WebhookDestinationUpdate::class => \MessageBird\Wire\Normalizer\WebhookDestinationUpdateNormalizer::class,

        \MessageBird\Wire\Model\WebhookDestinationUpdateConnector::class => \MessageBird\Wire\Normalizer\WebhookDestinationUpdateConnectorNormalizer::class,

        \MessageBird\Wire\Model\WebhookEndpointUpdate::class => \MessageBird\Wire\Normalizer\WebhookEndpointUpdateNormalizer::class,

        \MessageBird\Wire\Model\WebhookEndpointUpdateFilter::class => \MessageBird\Wire\Normalizer\WebhookEndpointUpdateFilterNormalizer::class,

        \MessageBird\Wire\Model\WebhookRotateSecretResponse::class => \MessageBird\Wire\Normalizer\WebhookRotateSecretResponseNormalizer::class,

        \MessageBird\Wire\Model\WebhookTestRequest::class => \MessageBird\Wire\Normalizer\WebhookTestRequestNormalizer::class,

        \MessageBird\Wire\Model\WebhookTestResponse::class => \MessageBird\Wire\Normalizer\WebhookTestResponseNormalizer::class,

        \MessageBird\Wire\Model\WebhookReplayRequest::class => \MessageBird\Wire\Normalizer\WebhookReplayRequestNormalizer::class,

        \MessageBird\Wire\Model\WebhookAttempt::class => \MessageBird\Wire\Normalizer\WebhookAttemptNormalizer::class,

        \MessageBird\Wire\Model\WebhookAttemptList::class => \MessageBird\Wire\Normalizer\WebhookAttemptListNormalizer::class,

        \MessageBird\Wire\Model\WebhookClientCertificateSigningRequest::class => \MessageBird\Wire\Normalizer\WebhookClientCertificateSigningRequestNormalizer::class,

        \MessageBird\Wire\Model\WebhookClientCertificate::class => \MessageBird\Wire\Normalizer\WebhookClientCertificateNormalizer::class,

        \MessageBird\Wire\Model\WebhookClientCertificateCertificate::class => \MessageBird\Wire\Normalizer\WebhookClientCertificateCertificateNormalizer::class,

        \MessageBird\Wire\Model\WebhookClientCertificateUpdate::class => \MessageBird\Wire\Normalizer\WebhookClientCertificateUpdateNormalizer::class,

        \MessageBird\Wire\Model\WebhookClientCertificateUpload::class => \MessageBird\Wire\Normalizer\WebhookClientCertificateUploadNormalizer::class,

        \MessageBird\Wire\Model\WebhookCallbackOAuthHost::class => \MessageBird\Wire\Normalizer\WebhookCallbackOAuthHostNormalizer::class,

        \MessageBird\Wire\Model\WebhookCallbackOAuthHostList::class => \MessageBird\Wire\Normalizer\WebhookCallbackOAuthHostListNormalizer::class,

        \MessageBird\Wire\Model\WebhookCallbackOAuthHostUpsert::class => \MessageBird\Wire\Normalizer\WebhookCallbackOAuthHostUpsertNormalizer::class,

        \MessageBird\Wire\Model\WebhookOAuthProfile::class => \MessageBird\Wire\Normalizer\WebhookOAuthProfileNormalizer::class,

        \MessageBird\Wire\Model\WebhookOAuthProfileList::class => \MessageBird\Wire\Normalizer\WebhookOAuthProfileListNormalizer::class,

        \MessageBird\Wire\Model\WebhookOAuthProfileCreate::class => \MessageBird\Wire\Normalizer\WebhookOAuthProfileCreateNormalizer::class,

        \MessageBird\Wire\Model\WebhookOAuthProfileUpdate::class => \MessageBird\Wire\Normalizer\WebhookOAuthProfileUpdateNormalizer::class,

        \MessageBird\Wire\Model\WebhookOAuthProfileTestResponse::class => \MessageBird\Wire\Normalizer\WebhookOAuthProfileTestResponseNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceMTLSSettings::class => \MessageBird\Wire\Normalizer\WorkspaceMTLSSettingsNormalizer::class,

        \MessageBird\Wire\Model\WorkspaceMTLSSettingsUpdate::class => \MessageBird\Wire\Normalizer\WorkspaceMTLSSettingsUpdateNormalizer::class,

        \MessageBird\Wire\Model\MTLSCertificateAuthority::class => \MessageBird\Wire\Normalizer\MTLSCertificateAuthorityNormalizer::class,

        \MessageBird\Wire\Model\MTLSCertificateAuthorityList::class => \MessageBird\Wire\Normalizer\MTLSCertificateAuthorityListNormalizer::class,

        \MessageBird\Wire\Model\MTLSCertificateAuthorityCreate::class => \MessageBird\Wire\Normalizer\MTLSCertificateAuthorityCreateNormalizer::class,

        \MessageBird\Wire\Model\VoicePartySIPEndpoint::class => \MessageBird\Wire\Normalizer\VoicePartySIPEndpointNormalizer::class,

        \MessageBird\Wire\Model\VoicePartyBridgePSTNEndpoint::class => \MessageBird\Wire\Normalizer\VoicePartyBridgePSTNEndpointNormalizer::class,

        \MessageBird\Wire\Model\VoicePartyBridgeSIPEndpoint::class => \MessageBird\Wire\Normalizer\VoicePartyBridgeSIPEndpointNormalizer::class,

        \MessageBird\Wire\Model\VoicePartyEndpoint::class => \MessageBird\Wire\Normalizer\VoicePartyEndpointNormalizer::class,

        \MessageBird\Wire\Model\VoiceParty::class => \MessageBird\Wire\Normalizer\VoicePartyNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegTranscriptCue::class => \MessageBird\Wire\Normalizer\VoiceLegTranscriptCueNormalizer::class,

        \MessageBird\Wire\Model\VoiceSessionCredential::class => \MessageBird\Wire\Normalizer\VoiceSessionCredentialNormalizer::class,

        \MessageBird\Wire\Model\VoiceActor::class => \MessageBird\Wire\Normalizer\VoiceActorNormalizer::class,

        \MessageBird\Wire\Model\VoiceMediaQuality::class => \MessageBird\Wire\Normalizer\VoiceMediaQualityNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegMediaPath::class => \MessageBird\Wire\Normalizer\VoiceLegMediaPathNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegCost::class => \MessageBird\Wire\Normalizer\VoiceLegCostNormalizer::class,

        \MessageBird\Wire\Model\VoiceLeg::class => \MessageBird\Wire\Normalizer\VoiceLegNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegActor::class => \MessageBird\Wire\Normalizer\VoiceLegActorNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegMedia::class => \MessageBird\Wire\Normalizer\VoiceLegMediaNormalizer::class,

        \MessageBird\Wire\Model\BillingPricingInterval::class => \MessageBird\Wire\Normalizer\BillingPricingIntervalNormalizer::class,

        \MessageBird\Wire\Model\BillingOperatorNetwork::class => \MessageBird\Wire\Normalizer\BillingOperatorNetworkNormalizer::class,

        \MessageBird\Wire\Model\BillingOperatorNetworkList::class => \MessageBird\Wire\Normalizer\BillingOperatorNetworkListNormalizer::class,

        \MessageBird\Wire\Model\NumberOwnership::class => \MessageBird\Wire\Normalizer\NumberOwnershipNormalizer::class,

        \MessageBird\Wire\Model\NumberPricing::class => \MessageBird\Wire\Normalizer\NumberPricingNormalizer::class,

        \MessageBird\Wire\Model\NumberPricingRecurringPrice::class => \MessageBird\Wire\Normalizer\NumberPricingRecurringPriceNormalizer::class,

        \MessageBird\Wire\Model\NumberPricingRecurringPeriod::class => \MessageBird\Wire\Normalizer\NumberPricingRecurringPeriodNormalizer::class,

        \MessageBird\Wire\Model\NumberPricingError::class => \MessageBird\Wire\Normalizer\NumberPricingErrorNormalizer::class,

        \MessageBird\Wire\Model\Number::class => \MessageBird\Wire\Normalizer\NumberNormalizer::class,

        \MessageBird\Wire\Model\NumberList::class => \MessageBird\Wire\Normalizer\NumberListNormalizer::class,

        \MessageBird\Wire\Model\AvailableNumberPricing::class => \MessageBird\Wire\Normalizer\AvailableNumberPricingNormalizer::class,

        \MessageBird\Wire\Model\AvailableNumberPricingSetupPrice::class => \MessageBird\Wire\Normalizer\AvailableNumberPricingSetupPriceNormalizer::class,

        \MessageBird\Wire\Model\AvailableNumberPricingRecurringPrice::class => \MessageBird\Wire\Normalizer\AvailableNumberPricingRecurringPriceNormalizer::class,

        \MessageBird\Wire\Model\AvailableNumberPricingRecurringPeriod::class => \MessageBird\Wire\Normalizer\AvailableNumberPricingRecurringPeriodNormalizer::class,

        \MessageBird\Wire\Model\AvailableNumber::class => \MessageBird\Wire\Normalizer\AvailableNumberNormalizer::class,

        \MessageBird\Wire\Model\AvailableNumberOwnershipRequirements::class => \MessageBird\Wire\Normalizer\AvailableNumberOwnershipRequirementsNormalizer::class,

        \MessageBird\Wire\Model\AvailableNumberList::class => \MessageBird\Wire\Normalizer\AvailableNumberListNormalizer::class,

        \MessageBird\Wire\Model\NumbersOrder::class => \MessageBird\Wire\Normalizer\NumbersOrderNormalizer::class,

        \MessageBird\Wire\Model\NumbersOrderOwnership::class => \MessageBird\Wire\Normalizer\NumbersOrderOwnershipNormalizer::class,

        \MessageBird\Wire\Model\NumbersOrderList::class => \MessageBird\Wire\Normalizer\NumbersOrderListNormalizer::class,

        \MessageBird\Wire\Model\NumbersOrderCompliance::class => \MessageBird\Wire\Normalizer\NumbersOrderComplianceNormalizer::class,

        \MessageBird\Wire\Model\NumbersOrderCreate::class => \MessageBird\Wire\Normalizer\NumbersOrderCreateNormalizer::class,

        \MessageBird\Wire\Model\NumberBulkCancel::class => \MessageBird\Wire\Normalizer\NumberBulkCancelNormalizer::class,

        \MessageBird\Wire\Model\NumberBulkCancelResultItem::class => \MessageBird\Wire\Normalizer\NumberBulkCancelResultItemNormalizer::class,

        \MessageBird\Wire\Model\NumberBulkCancelResult::class => \MessageBird\Wire\Normalizer\NumberBulkCancelResultNormalizer::class,

        \MessageBird\Wire\Model\NumberUpdate::class => \MessageBird\Wire\Normalizer\NumberUpdateNormalizer::class,

        \MessageBird\Wire\Model\BillingRate::class => \MessageBird\Wire\Normalizer\BillingRateNormalizer::class,

        \MessageBird\Wire\Model\BillingAMBRate::class => \MessageBird\Wire\Normalizer\BillingAMBRateNormalizer::class,

        \MessageBird\Wire\Model\BillingAMBRateList::class => \MessageBird\Wire\Normalizer\BillingAMBRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingEmailRate::class => \MessageBird\Wire\Normalizer\BillingEmailRateNormalizer::class,

        \MessageBird\Wire\Model\BillingEmailRateRecurringPeriod::class => \MessageBird\Wire\Normalizer\BillingEmailRateRecurringPeriodNormalizer::class,

        \MessageBird\Wire\Model\BillingEmailRateList::class => \MessageBird\Wire\Normalizer\BillingEmailRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingLookupEmailRate::class => \MessageBird\Wire\Normalizer\BillingLookupEmailRateNormalizer::class,

        \MessageBird\Wire\Model\BillingLookupEmailRateList::class => \MessageBird\Wire\Normalizer\BillingLookupEmailRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingLookupPhoneNumberRate::class => \MessageBird\Wire\Normalizer\BillingLookupPhoneNumberRateNormalizer::class,

        \MessageBird\Wire\Model\BillingLookupPhoneNumberRateList::class => \MessageBird\Wire\Normalizer\BillingLookupPhoneNumberRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingMMSInboundRate::class => \MessageBird\Wire\Normalizer\BillingMMSInboundRateNormalizer::class,

        \MessageBird\Wire\Model\BillingMMSInboundRateList::class => \MessageBird\Wire\Normalizer\BillingMMSInboundRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingMMSOutboundRate::class => \MessageBird\Wire\Normalizer\BillingMMSOutboundRateNormalizer::class,

        \MessageBird\Wire\Model\BillingMMSOutboundRateList::class => \MessageBird\Wire\Normalizer\BillingMMSOutboundRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingNumberRatePricing::class => \MessageBird\Wire\Normalizer\BillingNumberRatePricingNormalizer::class,

        \MessageBird\Wire\Model\BillingNumberRatePricingSetupPrice::class => \MessageBird\Wire\Normalizer\BillingNumberRatePricingSetupPriceNormalizer::class,

        \MessageBird\Wire\Model\BillingNumberRate::class => \MessageBird\Wire\Normalizer\BillingNumberRateNormalizer::class,

        \MessageBird\Wire\Model\BillingNumberRateList::class => \MessageBird\Wire\Normalizer\BillingNumberRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingSMS10DLCRatePricing::class => \MessageBird\Wire\Normalizer\BillingSMS10DLCRatePricingNormalizer::class,

        \MessageBird\Wire\Model\BillingSMS10DLCRatePricingSetupPrice::class => \MessageBird\Wire\Normalizer\BillingSMS10DLCRatePricingSetupPriceNormalizer::class,

        \MessageBird\Wire\Model\BillingSMS10DLCRatePricingRecurringPrice::class => \MessageBird\Wire\Normalizer\BillingSMS10DLCRatePricingRecurringPriceNormalizer::class,

        \MessageBird\Wire\Model\BillingSMS10DLCRatePricingRecurringPeriod::class => \MessageBird\Wire\Normalizer\BillingSMS10DLCRatePricingRecurringPeriodNormalizer::class,

        \MessageBird\Wire\Model\BillingSMS10DLCRate::class => \MessageBird\Wire\Normalizer\BillingSMS10DLCRateNormalizer::class,

        \MessageBird\Wire\Model\BillingSMS10DLCRateList::class => \MessageBird\Wire\Normalizer\BillingSMS10DLCRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingSMSInboundRate::class => \MessageBird\Wire\Normalizer\BillingSMSInboundRateNormalizer::class,

        \MessageBird\Wire\Model\BillingSMSInboundRateList::class => \MessageBird\Wire\Normalizer\BillingSMSInboundRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingSMSOutboundRate::class => \MessageBird\Wire\Normalizer\BillingSMSOutboundRateNormalizer::class,

        \MessageBird\Wire\Model\BillingSMSOutboundRateList::class => \MessageBird\Wire\Normalizer\BillingSMSOutboundRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingSMSSenderRatePricing::class => \MessageBird\Wire\Normalizer\BillingSMSSenderRatePricingNormalizer::class,

        \MessageBird\Wire\Model\BillingSMSSenderRatePricingSetupPrice::class => \MessageBird\Wire\Normalizer\BillingSMSSenderRatePricingSetupPriceNormalizer::class,

        \MessageBird\Wire\Model\BillingSMSSenderRatePricingRecurringPrice::class => \MessageBird\Wire\Normalizer\BillingSMSSenderRatePricingRecurringPriceNormalizer::class,

        \MessageBird\Wire\Model\BillingSMSSenderRatePricingRecurringPeriod::class => \MessageBird\Wire\Normalizer\BillingSMSSenderRatePricingRecurringPeriodNormalizer::class,

        \MessageBird\Wire\Model\BillingSMSSenderRate::class => \MessageBird\Wire\Normalizer\BillingSMSSenderRateNormalizer::class,

        \MessageBird\Wire\Model\BillingSMSSenderRateList::class => \MessageBird\Wire\Normalizer\BillingSMSSenderRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingVoiceFeatureRate::class => \MessageBird\Wire\Normalizer\BillingVoiceFeatureRateNormalizer::class,

        \MessageBird\Wire\Model\BillingVoiceFeatureRateList::class => \MessageBird\Wire\Normalizer\BillingVoiceFeatureRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingVoiceInboundRate::class => \MessageBird\Wire\Normalizer\BillingVoiceInboundRateNormalizer::class,

        \MessageBird\Wire\Model\BillingVoiceInboundRateList::class => \MessageBird\Wire\Normalizer\BillingVoiceInboundRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingVoiceOutboundRate::class => \MessageBird\Wire\Normalizer\BillingVoiceOutboundRateNormalizer::class,

        \MessageBird\Wire\Model\BillingVoiceOutboundRateList::class => \MessageBird\Wire\Normalizer\BillingVoiceOutboundRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingWhatsAppOutboundRate::class => \MessageBird\Wire\Normalizer\BillingWhatsAppOutboundRateNormalizer::class,

        \MessageBird\Wire\Model\BillingWhatsAppOutboundRateList::class => \MessageBird\Wire\Normalizer\BillingWhatsAppOutboundRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingWhatsAppCallingOutboundRate::class => \MessageBird\Wire\Normalizer\BillingWhatsAppCallingOutboundRateNormalizer::class,

        \MessageBird\Wire\Model\BillingWhatsAppCallingOutboundRateList::class => \MessageBird\Wire\Normalizer\BillingWhatsAppCallingOutboundRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingWhatsAppCallingInboundRate::class => \MessageBird\Wire\Normalizer\BillingWhatsAppCallingInboundRateNormalizer::class,

        \MessageBird\Wire\Model\BillingWhatsAppCallingInboundRateList::class => \MessageBird\Wire\Normalizer\BillingWhatsAppCallingInboundRateListNormalizer::class,

        \MessageBird\Wire\Model\BillingWalletPaymentUnderReview::class => \MessageBird\Wire\Normalizer\BillingWalletPaymentUnderReviewNormalizer::class,

        \MessageBird\Wire\Model\BillingWallet::class => \MessageBird\Wire\Normalizer\BillingWalletNormalizer::class,

        \MessageBird\Wire\Model\BillingWalletList::class => \MessageBird\Wire\Normalizer\BillingWalletListNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkIPACL::class => \MessageBird\Wire\Normalizer\VoiceTrunkIPACLNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkMedia::class => \MessageBird\Wire\Normalizer\VoiceTrunkMediaNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunk::class => \MessageBird\Wire\Normalizer\VoiceTrunkNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkList::class => \MessageBird\Wire\Normalizer\VoiceTrunkListNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkMediaCreate::class => \MessageBird\Wire\Normalizer\VoiceTrunkMediaCreateNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkCreate::class => \MessageBird\Wire\Normalizer\VoiceTrunkCreateNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkMediaUpdate::class => \MessageBird\Wire\Normalizer\VoiceTrunkMediaUpdateNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkIPACLCreate::class => \MessageBird\Wire\Normalizer\VoiceTrunkIPACLCreateNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkUpdate::class => \MessageBird\Wire\Normalizer\VoiceTrunkUpdateNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkGateway::class => \MessageBird\Wire\Normalizer\VoiceTrunkGatewayNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkGatewayList::class => \MessageBird\Wire\Normalizer\VoiceTrunkGatewayListNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkGatewayCreate::class => \MessageBird\Wire\Normalizer\VoiceTrunkGatewayCreateNormalizer::class,

        \MessageBird\Wire\Model\VoiceTrunkGatewayUpdate::class => \MessageBird\Wire\Normalizer\VoiceTrunkGatewayUpdateNormalizer::class,

        \MessageBird\Wire\Model\VoiceNumberDirections::class => \MessageBird\Wire\Normalizer\VoiceNumberDirectionsNormalizer::class,

        \MessageBird\Wire\Model\VoiceInboundConfiguration::class => \MessageBird\Wire\Normalizer\VoiceInboundConfigurationNormalizer::class,

        \MessageBird\Wire\Model\VoiceNumber::class => \MessageBird\Wire\Normalizer\VoiceNumberNormalizer::class,

        \MessageBird\Wire\Model\VoiceNumberList::class => \MessageBird\Wire\Normalizer\VoiceNumberListNormalizer::class,

        \MessageBird\Wire\Model\VoiceInboundConfigurationPut::class => \MessageBird\Wire\Normalizer\VoiceInboundConfigurationPutNormalizer::class,

        \MessageBird\Wire\Model\VoiceNumberUpdate::class => \MessageBird\Wire\Normalizer\VoiceNumberUpdateNormalizer::class,

        \MessageBird\Wire\Model\VoiceSettingsInboundConfiguration::class => \MessageBird\Wire\Normalizer\VoiceSettingsInboundConfigurationNormalizer::class,

        \MessageBird\Wire\Model\VoiceDailySpendLimitLimit::class => \MessageBird\Wire\Normalizer\VoiceDailySpendLimitLimitNormalizer::class,

        \MessageBird\Wire\Model\VoiceDailySpendLimitUsed::class => \MessageBird\Wire\Normalizer\VoiceDailySpendLimitUsedNormalizer::class,

        \MessageBird\Wire\Model\VoiceDailySpendLimitRemaining::class => \MessageBird\Wire\Normalizer\VoiceDailySpendLimitRemainingNormalizer::class,

        \MessageBird\Wire\Model\VoiceDailySpendLimitDefaultLimit::class => \MessageBird\Wire\Normalizer\VoiceDailySpendLimitDefaultLimitNormalizer::class,

        \MessageBird\Wire\Model\VoiceDailySpendLimitMaxLimit::class => \MessageBird\Wire\Normalizer\VoiceDailySpendLimitMaxLimitNormalizer::class,

        \MessageBird\Wire\Model\VoiceDailySpendLimitWorkspaceLimit::class => \MessageBird\Wire\Normalizer\VoiceDailySpendLimitWorkspaceLimitNormalizer::class,

        \MessageBird\Wire\Model\VoiceSettings::class => \MessageBird\Wire\Normalizer\VoiceSettingsNormalizer::class,

        \MessageBird\Wire\Model\VoiceSettingsDailySpendLimit::class => \MessageBird\Wire\Normalizer\VoiceSettingsDailySpendLimitNormalizer::class,

        \MessageBird\Wire\Model\VoiceSettingsInboundConfigurationPut::class => \MessageBird\Wire\Normalizer\VoiceSettingsInboundConfigurationPutNormalizer::class,

        \MessageBird\Wire\Model\VoiceDailySpendLimitUpdate::class => \MessageBird\Wire\Normalizer\VoiceDailySpendLimitUpdateNormalizer::class,

        \MessageBird\Wire\Model\VoiceDailySpendLimitUpdateWorkspaceLimit::class => \MessageBird\Wire\Normalizer\VoiceDailySpendLimitUpdateWorkspaceLimitNormalizer::class,

        \MessageBird\Wire\Model\VoiceSettingsUpdate::class => \MessageBird\Wire\Normalizer\VoiceSettingsUpdateNormalizer::class,

        \MessageBird\Wire\Model\VoiceVerifiedNumber::class => \MessageBird\Wire\Normalizer\VoiceVerifiedNumberNormalizer::class,

        \MessageBird\Wire\Model\VoiceVerifiedNumberList::class => \MessageBird\Wire\Normalizer\VoiceVerifiedNumberListNormalizer::class,

        \MessageBird\Wire\Model\VoiceVerifiedNumberCreate::class => \MessageBird\Wire\Normalizer\VoiceVerifiedNumberCreateNormalizer::class,

        \MessageBird\Wire\Model\VoiceVerifiedNumberUpdate::class => \MessageBird\Wire\Normalizer\VoiceVerifiedNumberUpdateNormalizer::class,

        \MessageBird\Wire\Model\VoiceVerifiedNumberVerifyRequest::class => \MessageBird\Wire\Normalizer\VoiceVerifiedNumberVerifyRequestNormalizer::class,

        \MessageBird\Wire\Model\VoiceRingGroup::class => \MessageBird\Wire\Normalizer\VoiceRingGroupNormalizer::class,

        \MessageBird\Wire\Model\VoiceRingGroupList::class => \MessageBird\Wire\Normalizer\VoiceRingGroupListNormalizer::class,

        \MessageBird\Wire\Model\VoiceRingGroupCreate::class => \MessageBird\Wire\Normalizer\VoiceRingGroupCreateNormalizer::class,

        \MessageBird\Wire\Model\VoiceRingGroupUpdate::class => \MessageBird\Wire\Normalizer\VoiceRingGroupUpdateNormalizer::class,

        \MessageBird\Wire\Model\VoiceRingGroupMember::class => \MessageBird\Wire\Normalizer\VoiceRingGroupMemberNormalizer::class,

        \MessageBird\Wire\Model\VoiceRingGroupMemberList::class => \MessageBird\Wire\Normalizer\VoiceRingGroupMemberListNormalizer::class,

        \MessageBird\Wire\Model\VoiceRingGroupMemberCreate::class => \MessageBird\Wire\Normalizer\VoiceRingGroupMemberCreateNormalizer::class,

        \MessageBird\Wire\Model\VoiceRingGroupSummary::class => \MessageBird\Wire\Normalizer\VoiceRingGroupSummaryNormalizer::class,

        \MessageBird\Wire\Model\VoiceRegistrationDevice::class => \MessageBird\Wire\Normalizer\VoiceRegistrationDeviceNormalizer::class,

        \MessageBird\Wire\Model\VoiceRegistration::class => \MessageBird\Wire\Normalizer\VoiceRegistrationNormalizer::class,

        \MessageBird\Wire\Model\VoiceRegistrationList::class => \MessageBird\Wire\Normalizer\VoiceRegistrationListNormalizer::class,

        \MessageBird\Wire\Model\VoiceRegistrationUpdate::class => \MessageBird\Wire\Normalizer\VoiceRegistrationUpdateNormalizer::class,

        \MessageBird\Wire\Model\VoiceSIPUser::class => \MessageBird\Wire\Normalizer\VoiceSIPUserNormalizer::class,

        \MessageBird\Wire\Model\VoiceSIPUserList::class => \MessageBird\Wire\Normalizer\VoiceSIPUserListNormalizer::class,

        \MessageBird\Wire\Model\VoiceSIPUserCreate::class => \MessageBird\Wire\Normalizer\VoiceSIPUserCreateNormalizer::class,

        \MessageBird\Wire\Model\VoiceSIPUserUpdate::class => \MessageBird\Wire\Normalizer\VoiceSIPUserUpdateNormalizer::class,

        \MessageBird\Wire\Model\VoiceSIPUserUpdateRoutingData::class => \MessageBird\Wire\Normalizer\VoiceSIPUserUpdateRoutingDataNormalizer::class,

        \MessageBird\Wire\Model\VoiceSIPUserCredentialIssue::class => \MessageBird\Wire\Normalizer\VoiceSIPUserCredentialIssueNormalizer::class,

        \MessageBird\Wire\Model\VoiceSIPUserCredential::class => \MessageBird\Wire\Normalizer\VoiceSIPUserCredentialNormalizer::class,

        \MessageBird\Wire\Model\VoiceDestinationDailySpendLimit::class => \MessageBird\Wire\Normalizer\VoiceDestinationDailySpendLimitNormalizer::class,

        \MessageBird\Wire\Model\VoiceDestinationDailySpendLimitLimit::class => \MessageBird\Wire\Normalizer\VoiceDestinationDailySpendLimitLimitNormalizer::class,

        \MessageBird\Wire\Model\VoiceDestinationDailySpendLimitUsed::class => \MessageBird\Wire\Normalizer\VoiceDestinationDailySpendLimitUsedNormalizer::class,

        \MessageBird\Wire\Model\VoiceDestinationDailySpendLimitRemaining::class => \MessageBird\Wire\Normalizer\VoiceDestinationDailySpendLimitRemainingNormalizer::class,

        \MessageBird\Wire\Model\VoiceDestination::class => \MessageBird\Wire\Normalizer\VoiceDestinationNormalizer::class,

        \MessageBird\Wire\Model\VoiceDestinationList::class => \MessageBird\Wire\Normalizer\VoiceDestinationListNormalizer::class,

        \MessageBird\Wire\Model\VoiceDestinationDailySpendLimitUpdate::class => \MessageBird\Wire\Normalizer\VoiceDestinationDailySpendLimitUpdateNormalizer::class,

        \MessageBird\Wire\Model\VoiceDestinationDailySpendLimitUpdateLimit::class => \MessageBird\Wire\Normalizer\VoiceDestinationDailySpendLimitUpdateLimitNormalizer::class,

        \MessageBird\Wire\Model\DestinationSetting::class => \MessageBird\Wire\Normalizer\DestinationSettingNormalizer::class,

        \MessageBird\Wire\Model\VoiceDestinationsUpdate::class => \MessageBird\Wire\Normalizer\VoiceDestinationsUpdateNormalizer::class,

        \MessageBird\Wire\Model\EsimZone::class => \MessageBird\Wire\Normalizer\EsimZoneNormalizer::class,

        \MessageBird\Wire\Model\EsimServiceCapabilities::class => \MessageBird\Wire\Normalizer\EsimServiceCapabilitiesNormalizer::class,

        \MessageBird\Wire\Model\EsimInstallation::class => \MessageBird\Wire\Normalizer\EsimInstallationNormalizer::class,

        \MessageBird\Wire\Model\EsimPackageBalance::class => \MessageBird\Wire\Normalizer\EsimPackageBalanceNormalizer::class,

        \MessageBird\Wire\Model\EsimPackage::class => \MessageBird\Wire\Normalizer\EsimPackageNormalizer::class,

        \MessageBird\Wire\Model\EsimPackagePrice::class => \MessageBird\Wire\Normalizer\EsimPackagePriceNormalizer::class,

        \MessageBird\Wire\Model\EsimZoneBalance::class => \MessageBird\Wire\Normalizer\EsimZoneBalanceNormalizer::class,

        \MessageBird\Wire\Model\EsimAvailableAction::class => \MessageBird\Wire\Normalizer\EsimAvailableActionNormalizer::class,

        \MessageBird\Wire\Model\Esim::class => \MessageBird\Wire\Normalizer\EsimNormalizer::class,

        \MessageBird\Wire\Model\EsimCapabilities::class => \MessageBird\Wire\Normalizer\EsimCapabilitiesNormalizer::class,

        \MessageBird\Wire\Model\EsimLastAttachment::class => \MessageBird\Wire\Normalizer\EsimLastAttachmentNormalizer::class,

        \MessageBird\Wire\Model\EsimDelivery::class => \MessageBird\Wire\Normalizer\EsimDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EsimOrderFunding::class => \MessageBird\Wire\Normalizer\EsimOrderFundingNormalizer::class,

        \MessageBird\Wire\Model\EsimOrderFundingRequiredAmount::class => \MessageBird\Wire\Normalizer\EsimOrderFundingRequiredAmountNormalizer::class,

        \MessageBird\Wire\Model\EsimOrder::class => \MessageBird\Wire\Normalizer\EsimOrderNormalizer::class,

        \MessageBird\Wire\Model\EsimOrderPrice::class => \MessageBird\Wire\Normalizer\EsimOrderPriceNormalizer::class,

        \MessageBird\Wire\Model\EsimOrderDelivery::class => \MessageBird\Wire\Normalizer\EsimOrderDeliveryNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegList::class => \MessageBird\Wire\Normalizer\VoiceLegListNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegRecordingMedia::class => \MessageBird\Wire\Normalizer\VoiceLegRecordingMediaNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegRecordingMediaSourceParty::class => \MessageBird\Wire\Normalizer\VoiceLegRecordingMediaSourcePartyNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegRecording::class => \MessageBird\Wire\Normalizer\VoiceLegRecordingNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegTranscript::class => \MessageBird\Wire\Normalizer\VoiceLegTranscriptNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegTranscriptSourceParty::class => \MessageBird\Wire\Normalizer\VoiceLegTranscriptSourcePartyNormalizer::class,

        \MessageBird\Wire\Model\VoiceLegRecordings::class => \MessageBird\Wire\Normalizer\VoiceLegRecordingsNormalizer::class,

        \MessageBird\Wire\Model\VoiceSequenceSavedExecutionEndpoint::class => \MessageBird\Wire\Normalizer\VoiceSequenceSavedExecutionEndpointNormalizer::class,

        \MessageBird\Wire\Model\VoiceSequenceSavedExecutionParty::class => \MessageBird\Wire\Normalizer\VoiceSequenceSavedExecutionPartyNormalizer::class,

        \MessageBird\Wire\Model\VoiceSequenceSavedExecutionCallSample::class => \MessageBird\Wire\Normalizer\VoiceSequenceSavedExecutionCallSampleNormalizer::class,

        \MessageBird\Wire\Model\VoiceSequenceSavedExecutionSample::class => \MessageBird\Wire\Normalizer\VoiceSequenceSavedExecutionSampleNormalizer::class,

        \MessageBird\Wire\Model\VoiceSequenceSavedPreview::class => \MessageBird\Wire\Normalizer\VoiceSequenceSavedPreviewNormalizer::class,

        \MessageBird\Wire\Model\VoiceSequencePresentation::class => \MessageBird\Wire\Normalizer\VoiceSequencePresentationNormalizer::class,

        \MessageBird\Wire\Model\VoiceSequenceDefinition::class => \MessageBird\Wire\Normalizer\VoiceSequenceDefinitionNormalizer::class,

        \MessageBird\Wire\Model\VoiceCallSequence::class => \MessageBird\Wire\Normalizer\VoiceCallSequenceNormalizer::class,

        \MessageBird\Wire\Model\VoiceCall::class => \MessageBird\Wire\Normalizer\VoiceCallNormalizer::class,

        \MessageBird\Wire\Model\CreateVoiceCallSequenceRequest::class => \MessageBird\Wire\Normalizer\CreateVoiceCallSequenceRequestNormalizer::class,

        \MessageBird\Wire\Model\CreateVoiceCallSequenceRequestDefinition::class => \MessageBird\Wire\Normalizer\CreateVoiceCallSequenceRequestDefinitionNormalizer::class,

        \MessageBird\Wire\Model\CreateVoiceCallRequest::class => \MessageBird\Wire\Normalizer\CreateVoiceCallRequestNormalizer::class,

        \MessageBird\Wire\Model\VoiceCallTranscriptCue::class => \MessageBird\Wire\Normalizer\VoiceCallTranscriptCueNormalizer::class,

        \MessageBird\Wire\Model\VoiceCallTranscript::class => \MessageBird\Wire\Normalizer\VoiceCallTranscriptNormalizer::class,

        \MessageBird\Wire\Model\EsimZoneList::class => \MessageBird\Wire\Normalizer\EsimZoneListNormalizer::class,

        \MessageBird\Wire\Model\EsimOfferPhone::class => \MessageBird\Wire\Normalizer\EsimOfferPhoneNormalizer::class,

        \MessageBird\Wire\Model\EsimOfferSummary::class => \MessageBird\Wire\Normalizer\EsimOfferSummaryNormalizer::class,

        \MessageBird\Wire\Model\EsimOfferSummaryPhone::class => \MessageBird\Wire\Normalizer\EsimOfferSummaryPhoneNormalizer::class,

        \MessageBird\Wire\Model\EsimOfferList::class => \MessageBird\Wire\Normalizer\EsimOfferListNormalizer::class,

        \MessageBird\Wire\Model\EsimOffer::class => \MessageBird\Wire\Normalizer\EsimOfferNormalizer::class,

        \MessageBird\Wire\Model\EsimOfferZone::class => \MessageBird\Wire\Normalizer\EsimOfferZoneNormalizer::class,

        \MessageBird\Wire\Model\EsimCountryRequirements::class => \MessageBird\Wire\Normalizer\EsimCountryRequirementsNormalizer::class,

        \MessageBird\Wire\Model\EsimOfferRequirements::class => \MessageBird\Wire\Normalizer\EsimOfferRequirementsNormalizer::class,

        \MessageBird\Wire\Model\EsimOrderBatchItem::class => \MessageBird\Wire\Normalizer\EsimOrderBatchItemNormalizer::class,

        \MessageBird\Wire\Model\EsimOrderBatchCreate::class => \MessageBird\Wire\Normalizer\EsimOrderBatchCreateNormalizer::class,

        \MessageBird\Wire\Model\EsimOrderBatch::class => \MessageBird\Wire\Normalizer\EsimOrderBatchNormalizer::class,

        \MessageBird\Wire\Model\EsimOrderList::class => \MessageBird\Wire\Normalizer\EsimOrderListNormalizer::class,

        \MessageBird\Wire\Model\EsimOrderRecurrence::class => \MessageBird\Wire\Normalizer\EsimOrderRecurrenceNormalizer::class,

        \MessageBird\Wire\Model\EsimOrderCreate::class => \MessageBird\Wire\Normalizer\EsimOrderCreateNormalizer::class,

        \MessageBird\Wire\Model\EsimOrderCreateExpectedPrice::class => \MessageBird\Wire\Normalizer\EsimOrderCreateExpectedPriceNormalizer::class,

        \MessageBird\Wire\Model\EsimCheckoutFunding::class => \MessageBird\Wire\Normalizer\EsimCheckoutFundingNormalizer::class,

        \MessageBird\Wire\Model\EsimCheckoutFundingShortfall::class => \MessageBird\Wire\Normalizer\EsimCheckoutFundingShortfallNormalizer::class,

        \MessageBird\Wire\Model\EsimCheckoutOneTime::class => \MessageBird\Wire\Normalizer\EsimCheckoutOneTimeNormalizer::class,

        \MessageBird\Wire\Model\EsimCheckoutRecurrence::class => \MessageBird\Wire\Normalizer\EsimCheckoutRecurrenceNormalizer::class,

        \MessageBird\Wire\Model\EsimCheckoutRecurrenceQuote::class => \MessageBird\Wire\Normalizer\EsimCheckoutRecurrenceQuoteNormalizer::class,

        \MessageBird\Wire\Model\EsimCheckoutOptions::class => \MessageBird\Wire\Normalizer\EsimCheckoutOptionsNormalizer::class,

        \MessageBird\Wire\Model\EsimRecurringOffer::class => \MessageBird\Wire\Normalizer\EsimRecurringOfferNormalizer::class,

        \MessageBird\Wire\Model\EsimRecurringSubscription::class => \MessageBird\Wire\Normalizer\EsimRecurringSubscriptionNormalizer::class,

        \MessageBird\Wire\Model\EsimRecurringSubscriptionPrice::class => \MessageBird\Wire\Normalizer\EsimRecurringSubscriptionPriceNormalizer::class,

        \MessageBird\Wire\Model\EsimRecurringSubscriptionList::class => \MessageBird\Wire\Normalizer\EsimRecurringSubscriptionListNormalizer::class,

        \MessageBird\Wire\Model\EsimRecurringSubscriptionCreate::class => \MessageBird\Wire\Normalizer\EsimRecurringSubscriptionCreateNormalizer::class,

        \MessageBird\Wire\Model\EsimRecurringPeriod::class => \MessageBird\Wire\Normalizer\EsimRecurringPeriodNormalizer::class,

        \MessageBird\Wire\Model\EsimRecurringPeriodList::class => \MessageBird\Wire\Normalizer\EsimRecurringPeriodListNormalizer::class,

        \MessageBird\Wire\Model\EsimSubscriber::class => \MessageBird\Wire\Normalizer\EsimSubscriberNormalizer::class,

        \MessageBird\Wire\Model\EsimSubscriberList::class => \MessageBird\Wire\Normalizer\EsimSubscriberListNormalizer::class,

        \MessageBird\Wire\Model\EsimSubscriberCreate::class => \MessageBird\Wire\Normalizer\EsimSubscriberCreateNormalizer::class,

        \MessageBird\Wire\Model\EsimAssignment::class => \MessageBird\Wire\Normalizer\EsimAssignmentNormalizer::class,

        \MessageBird\Wire\Model\EsimAssignmentCreate::class => \MessageBird\Wire\Normalizer\EsimAssignmentCreateNormalizer::class,

        \MessageBird\Wire\Model\EsimSummary::class => \MessageBird\Wire\Normalizer\EsimSummaryNormalizer::class,

        \MessageBird\Wire\Model\EsimSummaryRenewal::class => \MessageBird\Wire\Normalizer\EsimSummaryRenewalNormalizer::class,

        \MessageBird\Wire\Model\EsimList::class => \MessageBird\Wire\Normalizer\EsimListNormalizer::class,

        \MessageBird\Wire\Model\EsimUpdate::class => \MessageBird\Wire\Normalizer\EsimUpdateNormalizer::class,

        \MessageBird\Wire\Model\EsimInstallationInstructions::class => \MessageBird\Wire\Normalizer\EsimInstallationInstructionsNormalizer::class,

        \MessageBird\Wire\Model\EsimCredentials::class => \MessageBird\Wire\Normalizer\EsimCredentialsNormalizer::class,

        \MessageBird\Wire\Model\EsimCredentialsInstructions::class => \MessageBird\Wire\Normalizer\EsimCredentialsInstructionsNormalizer::class,

        \MessageBird\Wire\Model\EsimCredentialsDelivery::class => \MessageBird\Wire\Normalizer\EsimCredentialsDeliveryNormalizer::class,

        \MessageBird\Wire\Model\EsimCredentialsDeliveryInstallLink::class => \MessageBird\Wire\Normalizer\EsimCredentialsDeliveryInstallLinkNormalizer::class,

        \MessageBird\Wire\Model\EsimDeliveryList::class => \MessageBird\Wire\Normalizer\EsimDeliveryListNormalizer::class,

        \MessageBird\Wire\Model\EsimInstallLink::class => \MessageBird\Wire\Normalizer\EsimInstallLinkNormalizer::class,

        \MessageBird\Wire\Model\EsimPackageList::class => \MessageBird\Wire\Normalizer\EsimPackageListNormalizer::class,

        \MessageBird\Wire\Model\EsimCompatibleOfferList::class => \MessageBird\Wire\Normalizer\EsimCompatibleOfferListNormalizer::class,

        \MessageBird\Wire\Model\EsimSettings::class => \MessageBird\Wire\Normalizer\EsimSettingsNormalizer::class,

        \MessageBird\Wire\Model\EsimSettingsUpdate::class => \MessageBird\Wire\Normalizer\EsimSettingsUpdateNormalizer::class,

        \MessageBird\Wire\Model\EmailStatsComparisonDeltaWrapper::class => \MessageBird\Wire\Normalizer\EmailStatsComparisonDeltaWrapperNormalizer::class,

        \MessageBird\Wire\Model\SMSStatsComparisonDeltaWrapper::class => \MessageBird\Wire\Normalizer\SMSStatsComparisonDeltaWrapperNormalizer::class,

        \MessageBird\Wire\Model\SMSInboundStatsComparisonDeltaWrapper::class => \MessageBird\Wire\Normalizer\SMSInboundStatsComparisonDeltaWrapperNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppStatsComparisonDeltaWrapper::class => \MessageBird\Wire\Normalizer\WhatsAppStatsComparisonDeltaWrapperNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInboundStatsComparisonDeltaWrapper::class => \MessageBird\Wire\Normalizer\WhatsAppInboundStatsComparisonDeltaWrapperNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppNumberErrorWrapper::class => \MessageBird\Wire\Normalizer\WhatsAppNumberErrorWrapperNormalizer::class,

        \MessageBird\Wire\Model\SMSSenderDestinationsWrapper::class => \MessageBird\Wire\Normalizer\SMSSenderDestinationsWrapperNormalizer::class,

        \MessageBird\Wire\Model\VerificationFlashCallWrapper::class => \MessageBird\Wire\Normalizer\VerificationFlashCallWrapperNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveHeaderWrapper::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveHeaderWrapperNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveListWrapper::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveListWrapperNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveCtaUrlWrapper::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveCtaUrlWrapperNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppInteractiveVoiceCallWrapper::class => \MessageBird\Wire\Normalizer\WhatsAppInteractiveVoiceCallWrapperNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppMessageTemplateWrapper::class => \MessageBird\Wire\Normalizer\WhatsAppMessageTemplateWrapperNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppConversationRecipientWrapper::class => \MessageBird\Wire\Normalizer\WhatsAppConversationRecipientWrapperNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppAgentNotificationErrorWrapper::class => \MessageBird\Wire\Normalizer\WhatsAppAgentNotificationErrorWrapperNormalizer::class,

        \MessageBird\Wire\Model\AMBConversationAuthenticationWrapper::class => \MessageBird\Wire\Normalizer\AMBConversationAuthenticationWrapperNormalizer::class,

        \MessageBird\Wire\Model\WhatsAppBusinessAccountBanWrapper::class => \MessageBird\Wire\Normalizer\WhatsAppBusinessAccountBanWrapperNormalizer::class,

        \MessageBird\Wire\Model\EmailHealthSignalThresholdsWrapper::class => \MessageBird\Wire\Normalizer\EmailHealthSignalThresholdsWrapperNormalizer::class,

        \MessageBird\Wire\Model\AvailableNumberPricingWrapper::class => \MessageBird\Wire\Normalizer\AvailableNumberPricingWrapperNormalizer::class,

        \MessageBird\Wire\Model\EsimPackageBalanceWrapper::class => \MessageBird\Wire\Normalizer\EsimPackageBalanceWrapperNormalizer::class,

        \MessageBird\Wire\Model\EsimInstallationWrapper::class => \MessageBird\Wire\Normalizer\EsimInstallationWrapperNormalizer::class,

        \Jane\Component\JsonSchemaRuntime\Reference::class => \MessageBird\Wire\Runtime\Normalizer\ReferenceNormalizer::class,
    ], $normalizersCache = [];
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return array_key_exists($type, $this->normalizers);
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && array_key_exists(get_class($data), $this->normalizers);
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = $this->normalizers[get_class($data)];
        $normalizer = $this->getNormalizer($normalizerClass);
        return $normalizer->normalize($data, $format, $context);
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->normalizers[$type];
        $denormalizer = $this->getNormalizer($denormalizerClass);
        return $denormalizer->denormalize($data, $type, $format, $context);
    }
    private function getNormalizer(string $normalizerClass)
    {
        return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
    }
    private function initNormalizer(string $normalizerClass)
    {
        $normalizer = new $normalizerClass();
        $normalizer->setNormalizer($this->normalizer);
        $normalizer->setDenormalizer($this->denormalizer);
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [

            \MessageBird\Wire\Model\ErrorDetail::class => false,
            \MessageBird\Wire\Model\NextAction::class => false,
            \MessageBird\Wire\Model\RateLimitErrorContext::class => false,
            \MessageBird\Wire\Model\QuotaErrorContext::class => false,
            \MessageBird\Wire\Model\IncompletePeriodErrorContext::class => false,
            \MessageBird\Wire\Model\ErrorBody::class => false,
            \MessageBird\Wire\Model\Error::class => false,
            \MessageBird\Wire\Model\BulkRowError::class => false,
            \MessageBird\Wire\Model\WorkspaceNotificationEmails::class => false,
            \MessageBird\Wire\Model\Workspace::class => false,
            \MessageBird\Wire\Model\WorkspaceRateLimitAttribution::class => false,
            \MessageBird\Wire\Model\WorkspaceRateLimitUsage::class => false,
            \MessageBird\Wire\Model\WorkspaceRateLimit::class => false,
            \MessageBird\Wire\Model\WorkspaceRateLimitWorkspaceLimit::class => false,
            \MessageBird\Wire\Model\WorkspaceRateLimitList::class => false,
            \MessageBird\Wire\Model\WorkspaceQuotaUsage::class => false,
            \MessageBird\Wire\Model\WorkspaceQuota::class => false,
            \MessageBird\Wire\Model\WorkspaceQuotaWorkspaceLimit::class => false,
            \MessageBird\Wire\Model\WorkspaceQuotaList::class => false,
            \MessageBird\Wire\Model\EmailStatsSummaryPeriod::class => false,
            \MessageBird\Wire\Model\EmailBounceStatsWithRates::class => false,
            \MessageBird\Wire\Model\EmailDeliveryStats::class => false,
            \MessageBird\Wire\Model\EmailDeliveryStatsBounces::class => false,
            \MessageBird\Wire\Model\EmailEngagementStats::class => false,
            \MessageBird\Wire\Model\EmailLatencyQuantiles::class => false,
            \MessageBird\Wire\Model\EmailLatencyStats::class => false,
            \MessageBird\Wire\Model\EmailStatsComparisonDelta::class => false,
            \MessageBird\Wire\Model\EmailStatsComparison::class => false,
            \MessageBird\Wire\Model\EmailStatsComparisonDelivery::class => false,
            \MessageBird\Wire\Model\EmailStatsComparisonEngagement::class => false,
            \MessageBird\Wire\Model\EmailStatsComparisonLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsSummary::class => false,
            \MessageBird\Wire\Model\EmailStatsSummaryDelivery::class => false,
            \MessageBird\Wire\Model\EmailStatsSummaryEngagement::class => false,
            \MessageBird\Wire\Model\EmailStatsSummaryLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsSummaryComparison::class => false,
            \MessageBird\Wire\Model\EmailStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\EmailStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailStatsPointLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsPeriod::class => false,
            \MessageBird\Wire\Model\EmailSendingIpDeliveryStats::class => false,
            \MessageBird\Wire\Model\EmailSendingIpDeliveryStatsBounces::class => false,
            \MessageBird\Wire\Model\EmailDeliveryLatencyStats::class => false,
            \MessageBird\Wire\Model\EmailStatsSeriesPoint::class => false,
            \MessageBird\Wire\Model\EmailTagStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailTagStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\EmailTagStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailTagStatsPointLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsTagsResponse::class => false,
            \MessageBird\Wire\Model\EmailMailboxProviderDeliveryStats::class => false,
            \MessageBird\Wire\Model\EmailMailboxProviderDeliveryStatsBounces::class => false,
            \MessageBird\Wire\Model\EmailMailboxProviderStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailMailboxProviderStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\EmailMailboxProviderStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailMailboxProviderStatsPointLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsByMailboxProviderResponse::class => false,
            \MessageBird\Wire\Model\EmailRecipientDomainStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailRecipientDomainStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\EmailRecipientDomainStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailRecipientDomainStatsPointLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsByRecipientDomainResponse::class => false,
            \MessageBird\Wire\Model\EmailBounceStats::class => false,
            \MessageBird\Wire\Model\EmailBounceCodeStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailBounceCodeStatsPointBounces::class => false,
            \MessageBird\Wire\Model\EmailStatsByBounceCodeResponse::class => false,
            \MessageBird\Wire\Model\EmailComplaintTypeStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailStatsByComplaintTypeResponse::class => false,
            \MessageBird\Wire\Model\SMSStatsSummaryPeriod::class => false,
            \MessageBird\Wire\Model\SMSDeliveryStats::class => false,
            \MessageBird\Wire\Model\SMSLatencyQuantiles::class => false,
            \MessageBird\Wire\Model\SMSLatencyStats::class => false,
            \MessageBird\Wire\Model\SMSStatsComparisonDelta::class => false,
            \MessageBird\Wire\Model\SMSStatsComparison::class => false,
            \MessageBird\Wire\Model\SMSStatsComparisonDelivery::class => false,
            \MessageBird\Wire\Model\SMSStatsComparisonLatency::class => false,
            \MessageBird\Wire\Model\SMSStatsSummary::class => false,
            \MessageBird\Wire\Model\SMSStatsSummaryDelivery::class => false,
            \MessageBird\Wire\Model\SMSStatsSummaryLatency::class => false,
            \MessageBird\Wire\Model\SMSStatsSummaryComparison::class => false,
            \MessageBird\Wire\Model\SMSDeliveryCounts::class => false,
            \MessageBird\Wire\Model\SMSStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\SMSCountryStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSCountryStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\SMSCountryStatsPointLatency::class => false,
            \MessageBird\Wire\Model\SMSStatsByCountryResponse::class => false,
            \MessageBird\Wire\Model\SMSCarrierStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSCarrierStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\SMSCarrierStatsPointLatency::class => false,
            \MessageBird\Wire\Model\SMSStatsByCarrierResponse::class => false,
            \MessageBird\Wire\Model\SMSCategoryStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSCategoryStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\SMSCategoryStatsPointLatency::class => false,
            \MessageBird\Wire\Model\SMSStatsByCategoryResponse::class => false,
            \MessageBird\Wire\Model\SMSContentTypeStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSContentTypeStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\SMSContentTypeStatsPointLatency::class => false,
            \MessageBird\Wire\Model\SMSStatsByContentTypeResponse::class => false,
            \MessageBird\Wire\Model\SMSTagStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSTagStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\SMSTagStatsPointLatency::class => false,
            \MessageBird\Wire\Model\SMSStatsByTagResponse::class => false,
            \MessageBird\Wire\Model\SMSErrorCodeStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSErrorCodeStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\SMSErrorCodeStatsPointLatency::class => false,
            \MessageBird\Wire\Model\SMSStatsByErrorCodeResponse::class => false,
            \MessageBird\Wire\Model\SMSInboundStatsComparisonDelta::class => false,
            \MessageBird\Wire\Model\SMSInboundStatsComparison::class => false,
            \MessageBird\Wire\Model\SMSInboundStatsSummaryResponse::class => false,
            \MessageBird\Wire\Model\SMSInboundStatsSummaryResponseComparison::class => false,
            \MessageBird\Wire\Model\SMSInboundStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSInboundCountryStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSInboundStatsByCountryResponse::class => false,
            \MessageBird\Wire\Model\SMSInboundContentTypeStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSInboundStatsByContentTypeResponse::class => false,
            \MessageBird\Wire\Model\SMSInboundOperatorStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSInboundStatsByOperatorResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsSummaryPeriod::class => false,
            \MessageBird\Wire\Model\WhatsAppDeliveryStats::class => false,
            \MessageBird\Wire\Model\WhatsAppEngagementStats::class => false,
            \MessageBird\Wire\Model\WhatsAppLatencyQuantiles::class => false,
            \MessageBird\Wire\Model\WhatsAppLatencyStats::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsComparisonDelta::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsComparison::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsComparisonDelivery::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsComparisonEngagement::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsComparisonLatency::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsSummary::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsSummaryDelivery::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsSummaryEngagement::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsSummaryLatency::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsSummaryComparison::class => false,
            \MessageBird\Wire\Model\WhatsAppDeliveryCounts::class => false,
            \MessageBird\Wire\Model\WhatsAppEngagementCounts::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsPoint::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsPointLatency::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateCategoryStatsPoint::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateCategoryStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateCategoryStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateCategoryStatsPointLatency::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsByTemplateCategoryResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppTagStatsPoint::class => false,
            \MessageBird\Wire\Model\WhatsAppTagStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\WhatsAppTagStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\WhatsAppTagStatsPointLatency::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsByTagResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppCountryStatsPoint::class => false,
            \MessageBird\Wire\Model\WhatsAppCountryStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\WhatsAppCountryStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\WhatsAppCountryStatsPointLatency::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsByCountryResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppErrorCodeStatsPoint::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsByErrorCodeResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundStatsComparisonDelta::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundStatsComparison::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundStatsSummaryResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundStatsSummaryResponseComparison::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBStatsSummaryPeriod::class => false,
            \MessageBird\Wire\Model\AMBOutboundStatsCounts::class => false,
            \MessageBird\Wire\Model\AMBStatsQuantiles::class => false,
            \MessageBird\Wire\Model\AMBStatsLatency::class => false,
            \MessageBird\Wire\Model\AMBStatsComparisonDelta::class => false,
            \MessageBird\Wire\Model\AMBStatsComparison::class => false,
            \MessageBird\Wire\Model\AMBStatsSummary::class => false,
            \MessageBird\Wire\Model\AMBStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBMessageKindStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBStatsByMessageKindResponse::class => false,
            \MessageBird\Wire\Model\AMBCategoryStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBStatsByCategoryResponse::class => false,
            \MessageBird\Wire\Model\AMBTagStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBStatsByTagResponse::class => false,
            \MessageBird\Wire\Model\AMBErrorCodeStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBStatsByErrorCodeResponse::class => false,
            \MessageBird\Wire\Model\AMBInboundStatsComparisonDelta::class => false,
            \MessageBird\Wire\Model\AMBInboundStatsComparison::class => false,
            \MessageBird\Wire\Model\AMBInboundStatsSummary::class => false,
            \MessageBird\Wire\Model\AMBInboundStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBConversationStatsCounts::class => false,
            \MessageBird\Wire\Model\AMBConversationStatsComparisonDelta::class => false,
            \MessageBird\Wire\Model\AMBConversationStatsComparison::class => false,
            \MessageBird\Wire\Model\AMBConversationStatsSummary::class => false,
            \MessageBird\Wire\Model\AMBConversationStatsPoint::class => false,
            \MessageBird\Wire\Model\Money::class => false,
            \MessageBird\Wire\Model\OrganizationWorkspaceList::class => false,
            \MessageBird\Wire\Model\WorkspaceCreate::class => false,
            \MessageBird\Wire\Model\OrganizationWorkspaceUpdate::class => false,
            \MessageBird\Wire\Model\OrganizationWorkspaceWhatsAppNumberCreate::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberError::class => false,
            \MessageBird\Wire\Model\WhatsAppNumber::class => false,
            \MessageBird\Wire\Model\RealtimePublish::class => false,
            \MessageBird\Wire\Model\RealtimeChannelListItem::class => false,
            \MessageBird\Wire\Model\RealtimePublishResult::class => false,
            \MessageBird\Wire\Model\RealtimeBatchEvent::class => false,
            \MessageBird\Wire\Model\RealtimeBatchPublish::class => false,
            \MessageBird\Wire\Model\RealtimeBatchPublishResultItem::class => false,
            \MessageBird\Wire\Model\RealtimeBatchPublishResult::class => false,
            \MessageBird\Wire\Model\RealtimeChannelsList::class => false,
            \MessageBird\Wire\Model\RealtimeChannelInfo::class => false,
            \MessageBird\Wire\Model\RealtimeChannelMember::class => false,
            \MessageBird\Wire\Model\RealtimeChannelMembers::class => false,
            \MessageBird\Wire\Model\RealtimeMemberPublish::class => false,
            \MessageBird\Wire\Model\EmailAddress::class => false,
            \MessageBird\Wire\Model\Tag::class => false,
            \MessageBird\Wire\Model\EmailAttachmentRef::class => false,
            \MessageBird\Wire\Model\EmailMessage::class => false,
            \MessageBird\Wire\Model\EmailMessageList::class => false,
            \MessageBird\Wire\Model\EmailTemplateSend::class => false,
            \MessageBird\Wire\Model\EmailAttachment::class => false,
            \MessageBird\Wire\Model\EmailMessageSendRequest::class => false,
            \MessageBird\Wire\Model\EmailMessageSendRequestTemplate::class => false,
            \MessageBird\Wire\Model\EmailMessageBatchRequest::class => false,
            \MessageBird\Wire\Model\EmailMessageBatchItem::class => false,
            \MessageBird\Wire\Model\EmailMessageBatchResponse::class => false,
            \MessageBird\Wire\Model\EmailRecipient::class => false,
            \MessageBird\Wire\Model\EmailRecipientList::class => false,
            \MessageBird\Wire\Model\EmailEvent::class => false,
            \MessageBird\Wire\Model\EmailEventList::class => false,
            \MessageBird\Wire\Model\EmailMessageContent::class => false,
            \MessageBird\Wire\Model\EmailBroadcastAutomaticSeeding::class => false,
            \MessageBird\Wire\Model\EmailBroadcastTemplate::class => false,
            \MessageBird\Wire\Model\EmailBroadcastFundingHoldLimit::class => false,
            \MessageBird\Wire\Model\EmailBroadcastFundingHoldResolution::class => false,
            \MessageBird\Wire\Model\EmailBroadcastFundingHold::class => false,
            \MessageBird\Wire\Model\EmailBroadcastParameterProblem::class => false,
            \MessageBird\Wire\Model\EmailBroadcastFailureParameters::class => false,
            \MessageBird\Wire\Model\EmailBroadcast::class => false,
            \MessageBird\Wire\Model\EmailBroadcastList::class => false,
            \MessageBird\Wire\Model\EmailBroadcastAutomaticSeedingInput::class => false,
            \MessageBird\Wire\Model\EmailBroadcastTemplateCreate::class => false,
            \MessageBird\Wire\Model\EmailBroadcastCreateRequest::class => false,
            \MessageBird\Wire\Model\EmailBroadcastCreateRequestAutomaticSeeding::class => false,
            \MessageBird\Wire\Model\EmailBroadcastLimitResolution::class => false,
            \MessageBird\Wire\Model\EmailBroadcastCountAllowance::class => false,
            \MessageBird\Wire\Model\EmailBroadcastConcurrencyAllowance::class => false,
            \MessageBird\Wire\Model\EmailBroadcastUpdateRequest::class => false,
            \MessageBird\Wire\Model\EmailBroadcastUpdateRequestAutomaticSeeding::class => false,
            \MessageBird\Wire\Model\EmailBroadcastUpdateRequestTemplate::class => false,
            \MessageBird\Wire\Model\EmailBroadcastCounts::class => false,
            \MessageBird\Wire\Model\EmailBroadcastSendQuota::class => false,
            \MessageBird\Wire\Model\EmailBroadcastClickedLink::class => false,
            \MessageBird\Wire\Model\EmailBroadcastClickedLinkList::class => false,
            \MessageBird\Wire\Model\EmailBroadcastInputOverridesTemplate::class => false,
            \MessageBird\Wire\Model\EmailBroadcastValidationRequest::class => false,
            \MessageBird\Wire\Model\EmailBroadcastResolution::class => false,
            \MessageBird\Wire\Model\EmailBroadcastValidationResult::class => false,
            \MessageBird\Wire\Model\EmailBroadcastPreviewRequest::class => false,
            \MessageBird\Wire\Model\EmailBroadcastPreviewResult::class => false,
            \MessageBird\Wire\Model\EmailBroadcastTestRequest::class => false,
            \MessageBird\Wire\Model\EmailBroadcastTestResult::class => false,
            \MessageBird\Wire\Model\EmailBroadcastSendNowRequest::class => false,
            \MessageBird\Wire\Model\EmailBroadcastResume::class => false,
            \MessageBird\Wire\Model\Label::class => false,
            \MessageBird\Wire\Model\LabelList::class => false,
            \MessageBird\Wire\Model\LabelCreate::class => false,
            \MessageBird\Wire\Model\LabelUpdate::class => false,
            \MessageBird\Wire\Model\AudienceRef::class => false,
            \MessageBird\Wire\Model\Contact::class => false,
            \MessageBird\Wire\Model\ContactList::class => false,
            \MessageBird\Wire\Model\ContactCreateRequest::class => false,
            \MessageBird\Wire\Model\ContactBatchEntry::class => false,
            \MessageBird\Wire\Model\ContactUpsertRequest::class => false,
            \MessageBird\Wire\Model\ContactUpsertEntry::class => false,
            \MessageBird\Wire\Model\ContactUpsertError::class => false,
            \MessageBird\Wire\Model\ContactUpsertResultItem::class => false,
            \MessageBird\Wire\Model\ContactUpsertResult::class => false,
            \MessageBird\Wire\Model\ContactUpdateRequest::class => false,
            \MessageBird\Wire\Model\Audience::class => false,
            \MessageBird\Wire\Model\AudienceList::class => false,
            \MessageBird\Wire\Model\Preference::class => false,
            \MessageBird\Wire\Model\PreferenceList::class => false,
            \MessageBird\Wire\Model\PreferenceIndividualCreate::class => false,
            \MessageBird\Wire\Model\PreferenceWriteResult::class => false,
            \MessageBird\Wire\Model\ContactProperty::class => false,
            \MessageBird\Wire\Model\ContactPropertyList::class => false,
            \MessageBird\Wire\Model\ContactPropertyCreateRequest::class => false,
            \MessageBird\Wire\Model\ContactPropertyUpdateRequest::class => false,
            \MessageBird\Wire\Model\AudienceCreateRequest::class => false,
            \MessageBird\Wire\Model\AudienceUpdateRequest::class => false,
            \MessageBird\Wire\Model\AudienceMembershipSummary::class => false,
            \MessageBird\Wire\Model\AudienceMembershipResponse::class => false,
            \MessageBird\Wire\Model\AudienceMembershipStatisticsPeriod::class => false,
            \MessageBird\Wire\Model\AudienceMembershipStatisticsPoint::class => false,
            \MessageBird\Wire\Model\AudienceMembershipStatisticsResponse::class => false,
            \MessageBird\Wire\Model\AudienceMembershipStatisticsResponsePeriod::class => false,
            \MessageBird\Wire\Model\AudienceMember::class => false,
            \MessageBird\Wire\Model\AudienceMemberList::class => false,
            \MessageBird\Wire\Model\AudienceContactsAddRequest::class => false,
            \MessageBird\Wire\Model\AudienceContactsRemoveRequest::class => false,
            \MessageBird\Wire\Model\SMSBinary::class => false,
            \MessageBird\Wire\Model\SMSSegments::class => false,
            \MessageBird\Wire\Model\MessageCost::class => false,
            \MessageBird\Wire\Model\SMSMessageEffectiveOptions::class => false,
            \MessageBird\Wire\Model\SMSError::class => false,
            \MessageBird\Wire\Model\SMSFraud::class => false,
            \MessageBird\Wire\Model\SMSInReplyToMessage::class => false,
            \MessageBird\Wire\Model\SMSMedia::class => false,
            \MessageBird\Wire\Model\SMSMessage::class => false,
            \MessageBird\Wire\Model\SMSMessageBinary::class => false,
            \MessageBird\Wire\Model\SMSMessageOptions::class => false,
            \MessageBird\Wire\Model\SMSMessageFraud::class => false,
            \MessageBird\Wire\Model\SMSMessageInReplyToMessage::class => false,
            \MessageBird\Wire\Model\SMSMessageList::class => false,
            \MessageBird\Wire\Model\SMSSendOptions::class => false,
            \MessageBird\Wire\Model\SMSTemplateSend::class => false,
            \MessageBird\Wire\Model\SMSMessageSendRequest::class => false,
            \MessageBird\Wire\Model\SMSMessageSendRequestBinary::class => false,
            \MessageBird\Wire\Model\SMSMessageSendRequestOptions::class => false,
            \MessageBird\Wire\Model\SMSMessageSendRequestTemplate::class => false,
            \MessageBird\Wire\Model\SMSMessageBatchRequest::class => false,
            \MessageBird\Wire\Model\SMSBatchSummary::class => false,
            \MessageBird\Wire\Model\SMSMessageBatchResponse::class => false,
            \MessageBird\Wire\Model\SMSEvent::class => false,
            \MessageBird\Wire\Model\SMSEventList::class => false,
            \MessageBird\Wire\Model\SMSTemplateLanguageState::class => false,
            \MessageBird\Wire\Model\SMSTemplateSummary::class => false,
            \MessageBird\Wire\Model\SMSTemplateList::class => false,
            \MessageBird\Wire\Model\SMSTemplate::class => false,
            \MessageBird\Wire\Model\TemplateVariable::class => false,
            \MessageBird\Wire\Model\SMSTemplateVersionSummary::class => false,
            \MessageBird\Wire\Model\SMSTemplateVersionList::class => false,
            \MessageBird\Wire\Model\SMSTemplateVersionLanguage::class => false,
            \MessageBird\Wire\Model\SMSTemplateVersion::class => false,
            \MessageBird\Wire\Model\SMSTemplateLanguageSummary::class => false,
            \MessageBird\Wire\Model\SMSTemplateLanguageList::class => false,
            \MessageBird\Wire\Model\SMSTemplateLanguage::class => false,
            \MessageBird\Wire\Model\SMSSuppression::class => false,
            \MessageBird\Wire\Model\SMSSuppressionList::class => false,
            \MessageBird\Wire\Model\SMSSuppressionCreate::class => false,
            \MessageBird\Wire\Model\SMSKeywordRule::class => false,
            \MessageBird\Wire\Model\SMSKeywordRuleList::class => false,
            \MessageBird\Wire\Model\SMSKeywordRuleCreate::class => false,
            \MessageBird\Wire\Model\SMSKeywordRuleUpdate::class => false,
            \MessageBird\Wire\Model\ComplianceReusableDocument::class => false,
            \MessageBird\Wire\Model\ComplianceRequirementFieldOptionCondition::class => false,
            \MessageBird\Wire\Model\ComplianceRequirementFieldOption::class => false,
            \MessageBird\Wire\Model\ComplianceRequirementFieldOptionOfferedWhen::class => false,
            \MessageBird\Wire\Model\ComplianceFieldValidation::class => false,
            \MessageBird\Wire\Model\ComplianceRequirementField::class => false,
            \MessageBird\Wire\Model\ComplianceRequirementFieldValidation::class => false,
            \MessageBird\Wire\Model\Attachment::class => false,
            \MessageBird\Wire\Model\ComplianceIdentityAnswer::class => false,
            \MessageBird\Wire\Model\ComplianceIdentity::class => false,
            \MessageBird\Wire\Model\ComplianceIdentityList::class => false,
            \MessageBird\Wire\Model\ComplianceIdentityCreate::class => false,
            \MessageBird\Wire\Model\ValidationError::class => false,
            \MessageBird\Wire\Model\ComplianceIdentityUpdate::class => false,
            \MessageBird\Wire\Model\AttachmentList::class => false,
            \MessageBird\Wire\Model\AttachmentUpload::class => false,
            \MessageBird\Wire\Model\AssetUploadFile::class => false,
            \MessageBird\Wire\Model\AssetUploadSessionCreate::class => false,
            \MessageBird\Wire\Model\AssetUploadSessionResult::class => false,
            \MessageBird\Wire\Model\AssetUploadSessionLastError::class => false,
            \MessageBird\Wire\Model\AssetUploadInstruction::class => false,
            \MessageBird\Wire\Model\AssetUploadSessionInstruction::class => false,
            \MessageBird\Wire\Model\Asset::class => false,
            \MessageBird\Wire\Model\AssetUploadSessionDetails::class => false,
            \MessageBird\Wire\Model\AssetUploadSessionPrepared::class => false,
            \MessageBird\Wire\Model\AssetUploadSessionPreparedUpload::class => false,
            \MessageBird\Wire\Model\AssetUploadBrowserHandoff::class => false,
            \MessageBird\Wire\Model\AssetUploadBrowserHandoffSession::class => false,
            \MessageBird\Wire\Model\AssetList::class => false,
            \MessageBird\Wire\Model\AssetUpload::class => false,
            \MessageBird\Wire\Model\AssetUpdate::class => false,
            \MessageBird\Wire\Model\AssetReference::class => false,
            \MessageBird\Wire\Model\AssetReferenceList::class => false,
            \MessageBird\Wire\Model\AssetFolder::class => false,
            \MessageBird\Wire\Model\AssetFolderList::class => false,
            \MessageBird\Wire\Model\AssetFolderCreate::class => false,
            \MessageBird\Wire\Model\AssetFolderUpdate::class => false,
            \MessageBird\Wire\Model\ComplianceRequirement::class => false,
            \MessageBird\Wire\Model\ComplianceRequirementObligation::class => false,
            \MessageBird\Wire\Model\ComplianceSubmissionIdentity::class => false,
            \MessageBird\Wire\Model\ComplianceAnswer::class => false,
            \MessageBird\Wire\Model\ComplianceSubmissionCreate::class => false,
            \MessageBird\Wire\Model\ComplianceDomainProof::class => false,
            \MessageBird\Wire\Model\ComplianceSubmissionItem::class => false,
            \MessageBird\Wire\Model\ComplianceSubmission::class => false,
            \MessageBird\Wire\Model\ComplianceSubmissionDomainProof::class => false,
            \MessageBird\Wire\Model\ComplianceSubmissionResupply::class => false,
            \MessageBird\Wire\Model\SMSStatsSeriesPeriod::class => false,
            \MessageBird\Wire\Model\SMSStatsResponse::class => false,
            \MessageBird\Wire\Model\SMSOriginatorStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSOriginatorStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\SMSOriginatorStatsPointLatency::class => false,
            \MessageBird\Wire\Model\SMSStatsByOriginatorResponse::class => false,
            \MessageBird\Wire\Model\SMSCostCenterStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSCostCenterStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\SMSCostCenterStatsPointLatency::class => false,
            \MessageBird\Wire\Model\SMSStatsByCostCenterResponse::class => false,
            \MessageBird\Wire\Model\SMSStatusStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSStatsByStatusResponse::class => false,
            \MessageBird\Wire\Model\SMSInboundStatsResponse::class => false,
            \MessageBird\Wire\Model\SMSInboundNumberStatsPoint::class => false,
            \MessageBird\Wire\Model\SMSInboundStatsByNumberResponse::class => false,
            \MessageBird\Wire\Model\SMSSenderDestinations::class => false,
            \MessageBird\Wire\Model\SMSSender::class => false,
            \MessageBird\Wire\Model\SMSSenderList::class => false,
            \MessageBird\Wire\Model\SMSSenderCreate::class => false,
            \MessageBird\Wire\Model\SMSSenderRequirement::class => false,
            \MessageBird\Wire\Model\SMSSenderProgram::class => false,
            \MessageBird\Wire\Model\SMSSenderRequirementList::class => false,
            \MessageBird\Wire\Model\SMSCountryRegistrationCreate::class => false,
            \MessageBird\Wire\Model\SMSCountryRegistration::class => false,
            \MessageBird\Wire\Model\PhoneNumberLookupRequest::class => false,
            \MessageBird\Wire\Model\LookupClassification::class => false,
            \MessageBird\Wire\Model\LookupPresence::class => false,
            \MessageBird\Wire\Model\LookupRoaming::class => false,
            \MessageBird\Wire\Model\LookupSimSwap::class => false,
            \MessageBird\Wire\Model\LookupPortingEvent::class => false,
            \MessageBird\Wire\Model\LookupPorting::class => false,
            \MessageBird\Wire\Model\LookupScore::class => false,
            \MessageBird\Wire\Model\PhoneNumberLookup::class => false,
            \MessageBird\Wire\Model\PhoneNumberLookupNetworkInfo::class => false,
            \MessageBird\Wire\Model\PhoneNumberLookupOriginalNetworkInfo::class => false,
            \MessageBird\Wire\Model\PhoneNumberLookupClassification::class => false,
            \MessageBird\Wire\Model\PhoneNumberLookupPresence::class => false,
            \MessageBird\Wire\Model\PhoneNumberLookupRoaming::class => false,
            \MessageBird\Wire\Model\PhoneNumberLookupSimSwap::class => false,
            \MessageBird\Wire\Model\PhoneNumberLookupPorting::class => false,
            \MessageBird\Wire\Model\PhoneNumberLookupScore::class => false,
            \MessageBird\Wire\Model\EmailLookupRequest::class => false,
            \MessageBird\Wire\Model\EmailLookup::class => false,
            \MessageBird\Wire\Model\EmailLookupBatchRequest::class => false,
            \MessageBird\Wire\Model\EmailLookupBatchItem::class => false,
            \MessageBird\Wire\Model\EmailLookupBatchResponse::class => false,
            \MessageBird\Wire\Model\FlashCallTo::class => false,
            \MessageBird\Wire\Model\FlashCallCreateRequest::class => false,
            \MessageBird\Wire\Model\VerificationTo::class => false,
            \MessageBird\Wire\Model\VerificationChannelEntry::class => false,
            \MessageBird\Wire\Model\VerificationFlashCall::class => false,
            \MessageBird\Wire\Model\Verification::class => false,
            \MessageBird\Wire\Model\VerificationFlashCallSetup::class => false,
            \MessageBird\Wire\Model\VerificationFlashCallSetupSpendLimit::class => false,
            \MessageBird\Wire\Model\VerificationFlashCallSetupDefaultSpendLimit::class => false,
            \MessageBird\Wire\Model\VerificationFlashCallSetupMaxSpendLimit::class => false,
            \MessageBird\Wire\Model\VerificationFlashCallSetupWorkspaceSpendLimit::class => false,
            \MessageBird\Wire\Model\VerificationFlashCallSetupSavedWorkspaceSpendLimit::class => false,
            \MessageBird\Wire\Model\VerificationFlashCallSetupUpdate::class => false,
            \MessageBird\Wire\Model\VerificationFlashCallSetupUpdateWorkspaceSpendLimit::class => false,
            \MessageBird\Wire\Model\FlashCallCheckRequest::class => false,
            \MessageBird\Wire\Model\VerificationCheckResult::class => false,
            \MessageBird\Wire\Model\VerificationList::class => false,
            \MessageBird\Wire\Model\VerificationOptions::class => false,
            \MessageBird\Wire\Model\VerificationCreateRequest::class => false,
            \MessageBird\Wire\Model\VerificationCheckRequest::class => false,
            \MessageBird\Wire\Model\VerificationNextChannelRequest::class => false,
            \MessageBird\Wire\Model\WhatsAppCallingPermissionRecipient::class => false,
            \MessageBird\Wire\Model\WhatsAppCallingPermission::class => false,
            \MessageBird\Wire\Model\WhatsAppCallingPermissionTo::class => false,
            \MessageBird\Wire\Model\WhatsAppCallingPermissionList::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateExampleParameter::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateSupportedApp::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateButton::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateCardComponent::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateCard::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateComponent::class => false,
            \MessageBird\Wire\Model\WhatsAppAddress::class => false,
            \MessageBird\Wire\Model\WhatsAppLocationSend::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageTemplateComponentParameter::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageTemplateComponentParameterLocation::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageTemplateCardComponent::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageTemplateCard::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageTemplateComponent::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageTemplate::class => false,
            \MessageBird\Wire\Model\WhatsAppText::class => false,
            \MessageBird\Wire\Model\WhatsAppImage::class => false,
            \MessageBird\Wire\Model\WhatsAppVideo::class => false,
            \MessageBird\Wire\Model\WhatsAppAudio::class => false,
            \MessageBird\Wire\Model\WhatsAppSticker::class => false,
            \MessageBird\Wire\Model\WhatsAppDocument::class => false,
            \MessageBird\Wire\Model\WhatsAppLocation::class => false,
            \MessageBird\Wire\Model\WhatsAppContactName::class => false,
            \MessageBird\Wire\Model\WhatsAppContactOrg::class => false,
            \MessageBird\Wire\Model\WhatsAppContactPhone::class => false,
            \MessageBird\Wire\Model\WhatsAppContactEmail::class => false,
            \MessageBird\Wire\Model\WhatsAppContactUrl::class => false,
            \MessageBird\Wire\Model\WhatsAppContactAddress::class => false,
            \MessageBird\Wire\Model\WhatsAppContactCard::class => false,
            \MessageBird\Wire\Model\WhatsAppContactCardName::class => false,
            \MessageBird\Wire\Model\WhatsAppContactCardOrg::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveHeader::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveQuickReplyButton::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveCtaUrl::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveButton::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveButtonQuickReply::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveButtonCtaUrl::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveListRow::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveListSection::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveList::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveCard::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveCardHeader::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveVoiceCall::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractive::class => false,
            \MessageBird\Wire\Model\WhatsAppReferralMedia::class => false,
            \MessageBird\Wire\Model\WhatsAppReferral::class => false,
            \MessageBird\Wire\Model\WhatsAppCallPermissionReply::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveReply::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveReplyButton::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveReplyList::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveReplyCallPermission::class => false,
            \MessageBird\Wire\Model\WhatsAppUnsupported::class => false,
            \MessageBird\Wire\Model\WhatsAppReaction::class => false,
            \MessageBird\Wire\Model\WhatsAppReactionFrom::class => false,
            \MessageBird\Wire\Model\Actor::class => false,
            \MessageBird\Wire\Model\WhatsAppError::class => false,
            \MessageBird\Wire\Model\WhatsAppMessage::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageFrom::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageTo::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageText::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageImage::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageVideo::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageAudio::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageSticker::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageDocument::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageLocation::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageInteractive::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageReferral::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageInteractiveReply::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageUnsupported::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageList::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateSend::class => false,
            \MessageBird\Wire\Model\WhatsAppTextSend::class => false,
            \MessageBird\Wire\Model\WhatsAppImageSend::class => false,
            \MessageBird\Wire\Model\WhatsAppVideoSend::class => false,
            \MessageBird\Wire\Model\WhatsAppAudioSend::class => false,
            \MessageBird\Wire\Model\WhatsAppStickerSend::class => false,
            \MessageBird\Wire\Model\WhatsAppDocumentSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveHeaderSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveQuickReplyButtonSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveCtaUrlSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveButtonSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveButtonSendQuickReply::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveButtonSendCtaUrl::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveListRowSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveListSectionSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveListSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveCardHeaderSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveCardSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveCardSendHeader::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveVoiceCallSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveSend::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveSendHeader::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveSendList::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveSendCtaUrl::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveSendVoiceCall::class => false,
            \MessageBird\Wire\Model\WhatsAppContactNameSend::class => false,
            \MessageBird\Wire\Model\WhatsAppContactOrgSend::class => false,
            \MessageBird\Wire\Model\WhatsAppContactPhoneSend::class => false,
            \MessageBird\Wire\Model\WhatsAppContactEmailSend::class => false,
            \MessageBird\Wire\Model\WhatsAppContactUrlSend::class => false,
            \MessageBird\Wire\Model\WhatsAppContactAddressSend::class => false,
            \MessageBird\Wire\Model\WhatsAppContactCardSend::class => false,
            \MessageBird\Wire\Model\WhatsAppContactCardSendName::class => false,
            \MessageBird\Wire\Model\WhatsAppContactCardSendOrg::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageSendRequest::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageSendRequestTemplate::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageSendRequestText::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageSendRequestImage::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageSendRequestVideo::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageSendRequestAudio::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageSendRequestSticker::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageSendRequestDocument::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageSendRequestLocation::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageSendRequestInteractive::class => false,
            \MessageBird\Wire\Model\WhatsAppReadReceiptRequest::class => false,
            \MessageBird\Wire\Model\WhatsAppReadReceipt::class => false,
            \MessageBird\Wire\Model\WhatsAppEvent::class => false,
            \MessageBird\Wire\Model\WhatsAppEventRecipient::class => false,
            \MessageBird\Wire\Model\WhatsAppEventList::class => false,
            \MessageBird\Wire\Model\WhatsAppFileUpload::class => false,
            \MessageBird\Wire\Model\WhatsAppFile::class => false,
            \MessageBird\Wire\Model\WhatsAppReactionUpsert::class => false,
            \MessageBird\Wire\Model\WhatsAppReactionAccepted::class => false,
            \MessageBird\Wire\Model\WhatsAppReactionEvent::class => false,
            \MessageBird\Wire\Model\WhatsAppReactionEventFrom::class => false,
            \MessageBird\Wire\Model\WhatsAppReactionEventList::class => false,
            \MessageBird\Wire\Model\WhatsAppConversationRecipient::class => false,
            \MessageBird\Wire\Model\WhatsAppConversationServiceWindow::class => false,
            \MessageBird\Wire\Model\WhatsAppConversationLastMessage::class => false,
            \MessageBird\Wire\Model\WhatsAppConversation::class => false,
            \MessageBird\Wire\Model\WhatsAppConversationList::class => false,
            \MessageBird\Wire\Model\WhatsAppConversationUpdateRequest::class => false,
            \MessageBird\Wire\Model\WhatsAppConversationEvent::class => false,
            \MessageBird\Wire\Model\WhatsAppConversationEventList::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupError::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupOperationResult::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupOperation::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupParticipant::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupPinnedMessage::class => false,
            \MessageBird\Wire\Model\WhatsAppGroup::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupList::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupCreate::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupUpdate::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupInviteLink::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupPinnedMessageCreate::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupJoinRequest::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupJoinRequestList::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupJoinRequestDecision::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupJoinRequestFailure::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupJoinRequestFailureError::class => false,
            \MessageBird\Wire\Model\WhatsAppGroupJoinRequestDecisionResult::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateQuality::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateRejection::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateSubmissionError::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageState::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageStateRejection::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageStateError::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplate::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateList::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateExampleParameterWrite::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateSupportedAppWrite::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateButtonWrite::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateCardComponentWrite::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateCardWrite::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateComponentWrite::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageUpsert::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageUpsertParameterBindings::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageUpsertOptimizationSpec::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateCreate::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateSubmitProblem::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateUpdate::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateVersionSummary::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateVersionList::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateVersionLanguage::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateVersionLanguageParameterBindings::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateVersionLanguageRejection::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateVersionLanguageError::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateVersion::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateEvent::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateEventList::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateDuplicate::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateSubmit::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateSubmitResult::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateSubmitResultVersion::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageSummary::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageList::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplatePause::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguage::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageParameterBindings::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageOptimizationSpec::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageRejection::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageError::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageSaved::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateLanguageDiscard::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsSeriesPeriod::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateStatsPoint::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\WhatsAppTemplateStatsPointLatency::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsByTemplateResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppPhoneNumberStatsPoint::class => false,
            \MessageBird\Wire\Model\WhatsAppPhoneNumberStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\WhatsAppPhoneNumberStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\WhatsAppPhoneNumberStatsPointLatency::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsByPhoneNumberResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundStatsResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundPhoneNumberStatsPoint::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundStatsByPhoneNumberResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundAdStatsPoint::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundStatsByAdResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundPostStatsPoint::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundStatsByPostResponse::class => false,
            \MessageBird\Wire\Model\WhatsAppAgentNotificationError::class => false,
            \MessageBird\Wire\Model\WhatsAppAgentNotification::class => false,
            \MessageBird\Wire\Model\WhatsAppAgentNotificationList::class => false,
            \MessageBird\Wire\Model\WhatsAppAgentNotificationCreate::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberList::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberCreate::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberUpdate::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberEvent::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberEventList::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberCallButton::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberCallHoursRange::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberCallHoursWeekly::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberCallHoliday::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberCallingRestriction::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberCalling::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberCallingCallHours::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberCallingUpdate::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberCallingUpdateCallButton::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberCallingUpdateCallHours::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberProfile::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccount::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountEvent::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountEventList::class => false,
            \MessageBird\Wire\Model\AMBSuppression::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountList::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountCreate::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountUpdate::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountSubmission::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountSubmissionReadinessAttachment::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountSubmissionUseCasesAttachment::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountSubmissionVideoAttachment::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountSubmissionList::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountSubmissionCreate::class => false,
            \MessageBird\Wire\Model\AMBEntryPoint::class => false,
            \MessageBird\Wire\Model\AMBChannelSettings::class => false,
            \MessageBird\Wire\Model\AMBChannelSettingsUpdate::class => false,
            \MessageBird\Wire\Model\AMBRoutingRule::class => false,
            \MessageBird\Wire\Model\AMBRoutingRuleList::class => false,
            \MessageBird\Wire\Model\AMBRoutingRuleCreate::class => false,
            \MessageBird\Wire\Model\AMBRoutingRuleUpdate::class => false,
            \MessageBird\Wire\Model\AMBNativeAttachment::class => false,
            \MessageBird\Wire\Model\AMBLinkPreviews::class => false,
            \MessageBird\Wire\Model\AMBText::class => false,
            \MessageBird\Wire\Model\AMBNativeRichLinkImage::class => false,
            \MessageBird\Wire\Model\AMBNativeRichLinkVideo::class => false,
            \MessageBird\Wire\Model\AMBNativeRichLinkAssets::class => false,
            \MessageBird\Wire\Model\AMBNativeRichLinkData::class => false,
            \MessageBird\Wire\Model\AMBRichLinkConstruct::class => false,
            \MessageBird\Wire\Model\AMBRichLink::class => false,
            \MessageBird\Wire\Model\AMBMessageBubble::class => false,
            \MessageBird\Wire\Model\AMBNativeImage::class => false,
            \MessageBird\Wire\Model\AMBQuickReplyItem::class => false,
            \MessageBird\Wire\Model\AMBNativeQuickReply::class => false,
            \MessageBird\Wire\Model\AMBListPickerItem::class => false,
            \MessageBird\Wire\Model\AMBListPickerSection::class => false,
            \MessageBird\Wire\Model\AMBNativeListPicker::class => false,
            \MessageBird\Wire\Model\AMBLocation::class => false,
            \MessageBird\Wire\Model\AMBTimeSlot::class => false,
            \MessageBird\Wire\Model\AMBNativeEvent::class => false,
            \MessageBird\Wire\Model\AMBFormSplash::class => false,
            \MessageBird\Wire\Model\AMBNativeFormData::class => false,
            \MessageBird\Wire\Model\AMBNativeDynamic::class => false,
            \MessageBird\Wire\Model\AMBIMessageApp::class => false,
            \MessageBird\Wire\Model\AMBNativePayment::class => false,
            \MessageBird\Wire\Model\AMBNativeAuthentication::class => false,
            \MessageBird\Wire\Model\AMBInteractive::class => false,
            \MessageBird\Wire\Model\AMBNativeInboundImage::class => false,
            \MessageBird\Wire\Model\AMBNativeInboundQuickReply::class => false,
            \MessageBird\Wire\Model\AMBNativeInboundListPickerSection::class => false,
            \MessageBird\Wire\Model\AMBNativeInboundListPicker::class => false,
            \MessageBird\Wire\Model\AMBNativeInboundEvent::class => false,
            \MessageBird\Wire\Model\AMBInboundFormItem::class => false,
            \MessageBird\Wire\Model\AMBInboundFormSelection::class => false,
            \MessageBird\Wire\Model\AMBNativeInboundFormData::class => false,
            \MessageBird\Wire\Model\AMBNativeInboundDynamic::class => false,
            \MessageBird\Wire\Model\AMBNativeInboundPayment::class => false,
            \MessageBird\Wire\Model\AMBNativeInboundAuthentication::class => false,
            \MessageBird\Wire\Model\AMBInboundIMessageApp::class => false,
            \MessageBird\Wire\Model\AMBInteractiveReply::class => false,
            \MessageBird\Wire\Model\AMBMessagePart::class => false,
            \MessageBird\Wire\Model\AMBError::class => false,
            \MessageBird\Wire\Model\AMBMessage::class => false,
            \MessageBird\Wire\Model\AMBMessageText::class => false,
            \MessageBird\Wire\Model\AMBMessageRichLink::class => false,
            \MessageBird\Wire\Model\AMBMessageInteractive::class => false,
            \MessageBird\Wire\Model\AMBMessageInteractiveReply::class => false,
            \MessageBird\Wire\Model\AMBMessageList::class => false,
            \MessageBird\Wire\Model\AMBTemplateSend::class => false,
            \MessageBird\Wire\Model\AMBMessageSendRequest::class => false,
            \MessageBird\Wire\Model\AMBMessageSendRequestText::class => false,
            \MessageBird\Wire\Model\AMBMessageSendRequestRichLink::class => false,
            \MessageBird\Wire\Model\AMBMessageSendRequestInteractive::class => false,
            \MessageBird\Wire\Model\AMBMessageSendRequestTemplate::class => false,
            \MessageBird\Wire\Model\AMBMessageEvent::class => false,
            \MessageBird\Wire\Model\AMBMessageEventList::class => false,
            \MessageBird\Wire\Model\AMBInvitationNotification::class => false,
            \MessageBird\Wire\Model\AMBInvitation::class => false,
            \MessageBird\Wire\Model\AMBInvitationList::class => false,
            \MessageBird\Wire\Model\AMBInvitationCreate::class => false,
            \MessageBird\Wire\Model\AMBConversationRecipient::class => false,
            \MessageBird\Wire\Model\AMBConversationRouting::class => false,
            \MessageBird\Wire\Model\AMBConversationRoutingChange::class => false,
            \MessageBird\Wire\Model\AMBConversationLastMessage::class => false,
            \MessageBird\Wire\Model\AMBVerifiedIdentity::class => false,
            \MessageBird\Wire\Model\AMBAuthentication::class => false,
            \MessageBird\Wire\Model\AMBConversationVerifiedIdentity::class => false,
            \MessageBird\Wire\Model\AMBConversationAuthentication::class => false,
            \MessageBird\Wire\Model\AMBConversation::class => false,
            \MessageBird\Wire\Model\AMBConversationList::class => false,
            \MessageBird\Wire\Model\AMBConversationRoutingChangeDecision::class => false,
            \MessageBird\Wire\Model\AMBConversationUpdate::class => false,
            \MessageBird\Wire\Model\AMBAuthenticationTemplate::class => false,
            \MessageBird\Wire\Model\AMBAuthenticationCreate::class => false,
            \MessageBird\Wire\Model\AMBAuthenticationCreateTemplate::class => false,
            \MessageBird\Wire\Model\AMBPaymentLineItem::class => false,
            \MessageBird\Wire\Model\AMBPaymentShippingMethod::class => false,
            \MessageBird\Wire\Model\AMBPaymentCheckout::class => false,
            \MessageBird\Wire\Model\AMBPaymentAddress::class => false,
            \MessageBird\Wire\Model\AMBPayment::class => false,
            \MessageBird\Wire\Model\AMBPaymentShippingContact::class => false,
            \MessageBird\Wire\Model\AMBPaymentBillingContact::class => false,
            \MessageBird\Wire\Model\AMBPaymentLastError::class => false,
            \MessageBird\Wire\Model\AMBPaymentList::class => false,
            \MessageBird\Wire\Model\AMBPaymentTemplate::class => false,
            \MessageBird\Wire\Model\AMBPaymentCreate::class => false,
            \MessageBird\Wire\Model\AMBPaymentCreateTemplate::class => false,
            \MessageBird\Wire\Model\AMBConversationTypingRequest::class => false,
            \MessageBird\Wire\Model\AMBSuppressionList::class => false,
            \MessageBird\Wire\Model\AMBSuppressionCreate::class => false,
            \MessageBird\Wire\Model\AMBStatsSeriesPeriod::class => false,
            \MessageBird\Wire\Model\AMBStatsResponse::class => false,
            \MessageBird\Wire\Model\AMBBusinessAccountStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBStatsByBusinessResponse::class => false,
            \MessageBird\Wire\Model\AMBIntentStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBStatsByIntentResponse::class => false,
            \MessageBird\Wire\Model\AMBGroupStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBStatsByGroupResponse::class => false,
            \MessageBird\Wire\Model\AMBInboundStatsResponse::class => false,
            \MessageBird\Wire\Model\AMBInboundBusinessStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBInboundStatsByBusinessResponse::class => false,
            \MessageBird\Wire\Model\AMBInboundIntentStatsPoint::class => false,
            \MessageBird\Wire\Model\AMBInboundStatsByIntentResponse::class => false,
            \MessageBird\Wire\Model\AMBConversationStatsResponse::class => false,
            \MessageBird\Wire\Model\AMBTemplateLanguageState::class => false,
            \MessageBird\Wire\Model\AMBTemplateSummary::class => false,
            \MessageBird\Wire\Model\AMBTemplateList::class => false,
            \MessageBird\Wire\Model\AMBSignInMessage::class => false,
            \MessageBird\Wire\Model\AMBApplePayReceivedMessage::class => false,
            \MessageBird\Wire\Model\AMBApplePayReplyMessage::class => false,
            \MessageBird\Wire\Model\AMBApplePayMessage::class => false,
            \MessageBird\Wire\Model\AMBTemplate::class => false,
            \MessageBird\Wire\Model\AMBTemplateVersionSummary::class => false,
            \MessageBird\Wire\Model\AMBTemplateVersionList::class => false,
            \MessageBird\Wire\Model\AMBTemplateVersionLanguage::class => false,
            \MessageBird\Wire\Model\AMBTemplateVersionLanguageText::class => false,
            \MessageBird\Wire\Model\AMBTemplateVersionLanguageRichLink::class => false,
            \MessageBird\Wire\Model\AMBTemplateVersionLanguageInteractive::class => false,
            \MessageBird\Wire\Model\AMBTemplateVersionLanguageSignIn::class => false,
            \MessageBird\Wire\Model\AMBTemplateVersionLanguageApplePay::class => false,
            \MessageBird\Wire\Model\AMBTemplateVersion::class => false,
            \MessageBird\Wire\Model\AMBTemplateLanguageSummary::class => false,
            \MessageBird\Wire\Model\AMBTemplateLanguageList::class => false,
            \MessageBird\Wire\Model\AMBTemplateLanguage::class => false,
            \MessageBird\Wire\Model\AMBTemplateLanguageText::class => false,
            \MessageBird\Wire\Model\AMBTemplateLanguageRichLink::class => false,
            \MessageBird\Wire\Model\AMBTemplateLanguageInteractive::class => false,
            \MessageBird\Wire\Model\AMBTemplateLanguageSignIn::class => false,
            \MessageBird\Wire\Model\AMBTemplateLanguageApplePay::class => false,
            \MessageBird\Wire\Model\WhatsAppBusinessPortfolio::class => false,
            \MessageBird\Wire\Model\WhatsAppBusinessAccountBan::class => false,
            \MessageBird\Wire\Model\WhatsAppMetaHealthError::class => false,
            \MessageBird\Wire\Model\WhatsAppMetaHealthEntity::class => false,
            \MessageBird\Wire\Model\WhatsAppMetaHealthStatus::class => false,
            \MessageBird\Wire\Model\WhatsAppBusinessAccount::class => false,
            \MessageBird\Wire\Model\WhatsAppBusinessAccountPortfolio::class => false,
            \MessageBird\Wire\Model\WhatsAppBusinessAccountMetaHealthStatus::class => false,
            \MessageBird\Wire\Model\WhatsAppBusinessAccountList::class => false,
            \MessageBird\Wire\Model\WhatsAppReachEstimateRow::class => false,
            \MessageBird\Wire\Model\WhatsAppReachEstimate::class => false,
            \MessageBird\Wire\Model\WhatsAppSuppression::class => false,
            \MessageBird\Wire\Model\WhatsAppSuppressionList::class => false,
            \MessageBird\Wire\Model\WhatsAppSuppressionCreate::class => false,
            \MessageBird\Wire\Model\WhatsAppKeywordRule::class => false,
            \MessageBird\Wire\Model\WhatsAppKeywordRuleList::class => false,
            \MessageBird\Wire\Model\WhatsAppKeywordRuleCreate::class => false,
            \MessageBird\Wire\Model\WhatsAppKeywordRuleUpdate::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsWeighting::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsMeasurement::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsFreshness::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsWindow::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsComparedTo::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsPlacementCounts::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsPlacementDeltaPts::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsPlacementSummary::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsPlacementSummaryRawCounts::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsPlacementProvider::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsPlacementProviders::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsPlacementSeriesPoint::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsPlacementSeries::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsGmailTabCategory::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsGmailTabs::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsPlacementIpDetail::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsPlacementIpDetails::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsPlacement::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsAuthPassRate::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsDmarc::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsAuthSource::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsAuthSources::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsAuthentication::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsComplaintPeak::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsComplaintRate::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsComplaintSeriesPoint::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsComplaintSeries::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsComplaints::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSpamTrapTypeCount::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSpamTrapSourceCount::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSpamTrapHit::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSpamTrapHits::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSpamTraps::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsBlocklistListing::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsBlocklistTarget::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsBlocklists::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsIndustryBenchmark::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsIndustryBenchmarkIndustry::class => false,
            \MessageBird\Wire\Model\AutomaticSeedingSettings::class => false,
            \MessageBird\Wire\Model\AutomaticSeedingSettingsUpdate::class => false,
            \MessageBird\Wire\Model\AutomaticSeedingRotate::class => false,
            \MessageBird\Wire\Model\AutomaticSeedingProgress::class => false,
            \MessageBird\Wire\Model\AutomaticSeedingIssue::class => false,
            \MessageBird\Wire\Model\AutomaticSeedingRun::class => false,
            \MessageBird\Wire\Model\AutomaticSeedingRunList::class => false,
            \MessageBird\Wire\Model\AutomaticSeedingSourceObservation::class => false,
            \MessageBird\Wire\Model\AutomaticSeedingSourceList::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTestRow::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTestList::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsGmailCategory::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTestProvider::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedSpamConcentration::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTestProviders::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTestAuth::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedEngagementSplitRow::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedEngagementSplit::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTestDetail::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTestQuota::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTests::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTestCreate::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedAddress::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTestRegistration::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedListTypeOption::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedRegionOption::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedEngagementProfileOption::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTestConfiguration::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedProviderCoverage::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTestCoverage::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsSeedTest::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsDomain::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsDomains::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsDomainUpdate::class => false,
            \MessageBird\Wire\Model\EmailInboxInsightsDomainMonitoringResult::class => false,
            \MessageBird\Wire\Model\EmailStatsSeriesPeriod::class => false,
            \MessageBird\Wire\Model\EmailStatsResponse::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryBrandFilter::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryStringFilter::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryCategoryFilter::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryTemplateFilter::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryTagFilter::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryIPPoolFilter::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryBroadcastFilter::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryFilters::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryRequest::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryDimensions::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryMetrics::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryPoint::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryGroup::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryPeriod::class => false,
            \MessageBird\Wire\Model\EmailStatsQueryResponse::class => false,
            \MessageBird\Wire\Model\EmailSendingIpStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailSendingIpStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\EmailSendingIpStatsPointLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsBySendingIpResponse::class => false,
            \MessageBird\Wire\Model\EmailSendingDomainStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailSendingDomainStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\EmailSendingDomainStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailSendingDomainStatsPointLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsBySendingDomainResponse::class => false,
            \MessageBird\Wire\Model\EmailCategoryStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailCategoryStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\EmailCategoryStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailCategoryStatsPointLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsByCategoryResponse::class => false,
            \MessageBird\Wire\Model\EmailMailboxProviderRegionStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailMailboxProviderRegionStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\EmailMailboxProviderRegionStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailMailboxProviderRegionStatsPointLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsByMailboxProviderRegionResponse::class => false,
            \MessageBird\Wire\Model\EmailTemplateStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailTemplateStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\EmailTemplateStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailTemplateStatsPointLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsByTemplateResponse::class => false,
            \MessageBird\Wire\Model\EmailEngagementCounts::class => false,
            \MessageBird\Wire\Model\EmailLocationStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailLocationStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailStatsByLocationResponse::class => false,
            \MessageBird\Wire\Model\EmailClientStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailClientStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailStatsByClientResponse::class => false,
            \MessageBird\Wire\Model\EmailBroadcastStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailBroadcastStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\EmailBroadcastStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailBroadcastStatsPointLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsByBroadcastResponse::class => false,
            \MessageBird\Wire\Model\EmailStatsBrandPeriod::class => false,
            \MessageBird\Wire\Model\EmailBrandStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailBrandStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\EmailBrandStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\EmailBrandStatsPointLatency::class => false,
            \MessageBird\Wire\Model\EmailStatsByBrandResponse::class => false,
            \MessageBird\Wire\Model\EmailUnsubscribeScopeStatsPoint::class => false,
            \MessageBird\Wire\Model\EmailStatsUnsubscribesResponse::class => false,
            \MessageBird\Wire\Model\EmailHealthSignalThresholds::class => false,
            \MessageBird\Wire\Model\EmailHealthSignal::class => false,
            \MessageBird\Wire\Model\EmailHealth::class => false,
            \MessageBird\Wire\Model\DomainSettings::class => false,
            \MessageBird\Wire\Model\DomainDKIM::class => false,
            \MessageBird\Wire\Model\DomainCapabilityPending::class => false,
            \MessageBird\Wire\Model\DomainCapability::class => false,
            \MessageBird\Wire\Model\DomainCapabilities::class => false,
            \MessageBird\Wire\Model\DomainReceiving::class => false,
            \MessageBird\Wire\Model\DNSRecord::class => false,
            \MessageBird\Wire\Model\Domain::class => false,
            \MessageBird\Wire\Model\DomainList::class => false,
            \MessageBird\Wire\Model\DomainReturnPathConfig::class => false,
            \MessageBird\Wire\Model\DomainTrackingConfig::class => false,
            \MessageBird\Wire\Model\DomainDKIMConfig::class => false,
            \MessageBird\Wire\Model\DomainCreate::class => false,
            \MessageBird\Wire\Model\DomainInboundConfig::class => false,
            \MessageBird\Wire\Model\DomainUpdate::class => false,
            \MessageBird\Wire\Model\DomainUpdateTracking::class => false,
            \MessageBird\Wire\Model\DomainEvent::class => false,
            \MessageBird\Wire\Model\DomainEventList::class => false,
            \MessageBird\Wire\Model\ShareDomainDnsRequest::class => false,
            \MessageBird\Wire\Model\SuppressionScope::class => false,
            \MessageBird\Wire\Model\Suppression::class => false,
            \MessageBird\Wire\Model\SuppressionList::class => false,
            \MessageBird\Wire\Model\SuppressionCreate::class => false,
            \MessageBird\Wire\Model\EmailTopic::class => false,
            \MessageBird\Wire\Model\EmailTopicList::class => false,
            \MessageBird\Wire\Model\EmailTopicCreate::class => false,
            \MessageBird\Wire\Model\EmailTopicUpdate::class => false,
            \MessageBird\Wire\Model\EmailTopicRecipientCheckRequest::class => false,
            \MessageBird\Wire\Model\EmailTopicRecipientCheckResponse::class => false,
            \MessageBird\Wire\Model\EmailCompetitivePeriod::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveWatchlistSummary::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveWatchlistRowProvenance::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveRental::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveWatchlistRow::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveWatchlistRowLastCampaign::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveWatchlistRowRental::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveWatchlistBrand::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveCost::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveWatchlist::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveNotableEvidence::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveCampaign::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveNotableCampaign::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveNotableCampaignClaim::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveNotableFeed::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveWatchlistBrandCreate::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveProviderPlacement::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveBrandProfile::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveCampaignFeed::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveCampaignDetail::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveSendTimeCell::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveSendTimeGrid::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveSendTimeGridPeakSendWindow::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveBrandMatch::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveBrandSearchResults::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveVolumePoint::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveBrandSeries::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveVolumeSeries::class => false,
            \MessageBird\Wire\Model\EmailCompetitivePricingEstimatePrice::class => false,
            \MessageBird\Wire\Model\EmailCompetitivePricingEstimate::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExcludedDomain::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveCompanyBrand::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveDeclaration::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveDeclarationUpdate::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestion::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveDeclarationSuggestions::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreBrandRef::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreCompanyRef::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreEspRef::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreIndustryRef::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreEntities::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreBrandDomain::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreBrand::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreBrandList::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExplorePeriod::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreVolumeTotal::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreVolumeBucket::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreVolume::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExplorePlacementRow::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExplorePlacement::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreCadence::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreReadRate::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreEsp::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreMeasures::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreCampaign::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreCampaignList::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreAudienceRow::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreOverlap::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreCompetingAudiences::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreResearchRequest::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreResearchBrand::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreResearchRow::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreDomainResearch::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreCampaignSearchList::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreCampaignDetail::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExplorationTarget::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploration::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreEstimate::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreEstimateRequest::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreIpPlacementRow::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreIpSampleCampaign::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreIp::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreIpRangeTotal::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreIpRow::class => false,
            \MessageBird\Wire\Model\EmailCompetitiveExploreIpRangeScan::class => false,
            \MessageBird\Wire\Model\EmailBlock::class => false,
            \MessageBird\Wire\Model\EmailBlockList::class => false,
            \MessageBird\Wire\Model\EmailBlockFragment::class => false,
            \MessageBird\Wire\Model\EmailBlockCreate::class => false,
            \MessageBird\Wire\Model\EmailBlockFragmentValidationRequest::class => false,
            \MessageBird\Wire\Model\EmailBlockFragmentValidation::class => false,
            \MessageBird\Wire\Model\EmailBlockUpdate::class => false,
            \MessageBird\Wire\Model\EmailBlockDuplicate::class => false,
            \MessageBird\Wire\Model\EmailBlockPublishLanguage::class => false,
            \MessageBird\Wire\Model\EmailBlockPublish::class => false,
            \MessageBird\Wire\Model\EmailBlockSubmissionLanguage::class => false,
            \MessageBird\Wire\Model\EmailBlockPublishedRevision::class => false,
            \MessageBird\Wire\Model\EmailBlockSubmission::class => false,
            \MessageBird\Wire\Model\EmailBlockLanguageSummary::class => false,
            \MessageBird\Wire\Model\EmailBlockLanguageList::class => false,
            \MessageBird\Wire\Model\EmailBlockLanguage::class => false,
            \MessageBird\Wire\Model\EmailBlockLanguageUpsert::class => false,
            \MessageBird\Wire\Model\EmailBlockRevisionSummary::class => false,
            \MessageBird\Wire\Model\EmailBlockRevisionList::class => false,
            \MessageBird\Wire\Model\EmailBlockRevision::class => false,
            \MessageBird\Wire\Model\EmailTemplateLanguageState::class => false,
            \MessageBird\Wire\Model\EmailTemplateSummary::class => false,
            \MessageBird\Wire\Model\EmailTemplateList::class => false,
            \MessageBird\Wire\Model\EmailTemplateSharedBlockBinding::class => false,
            \MessageBird\Wire\Model\EmailTemplateSharedBlocks::class => false,
            \MessageBird\Wire\Model\EmailTemplateLanguageContent::class => false,
            \MessageBird\Wire\Model\EmailTemplateLanguageContentSharedBlocks::class => false,
            \MessageBird\Wire\Model\EmailTemplateCreate::class => false,
            \MessageBird\Wire\Model\EmailTemplate::class => false,
            \MessageBird\Wire\Model\EmailTemplatePreviewContent::class => false,
            \MessageBird\Wire\Model\EmailTemplateUpdate::class => false,
            \MessageBird\Wire\Model\EmailTemplateDuplicate::class => false,
            \MessageBird\Wire\Model\EmailTemplateUseConstraint::class => false,
            \MessageBird\Wire\Model\EmailTemplateParameter::class => false,
            \MessageBird\Wire\Model\EmailTemplateVariable::class => false,
            \MessageBird\Wire\Model\EmailTemplateParameters::class => false,
            \MessageBird\Wire\Model\EmailTemplatePreviewRequest::class => false,
            \MessageBird\Wire\Model\EmailTemplatePreviewRequestContent::class => false,
            \MessageBird\Wire\Model\EmailClientSupport::class => false,
            \MessageBird\Wire\Model\EmailCompatibilityFinding::class => false,
            \MessageBird\Wire\Model\EmailTemplatePreview::class => false,
            \MessageBird\Wire\Model\EmailTemplateVersionSummary::class => false,
            \MessageBird\Wire\Model\EmailTemplateVersionSummaryUpdatedBy::class => false,
            \MessageBird\Wire\Model\EmailTemplateVersionList::class => false,
            \MessageBird\Wire\Model\EmailTemplateBroadcastSummary::class => false,
            \MessageBird\Wire\Model\EmailTemplateBroadcastList::class => false,
            \MessageBird\Wire\Model\EmailTemplateVersion::class => false,
            \MessageBird\Wire\Model\EmailTemplateVersionUpdatedBy::class => false,
            \MessageBird\Wire\Model\EmailTemplateLanguageSummary::class => false,
            \MessageBird\Wire\Model\EmailTemplateLanguageList::class => false,
            \MessageBird\Wire\Model\EmailTemplateLanguage::class => false,
            \MessageBird\Wire\Model\EmailTemplateLanguageUpsert::class => false,
            \MessageBird\Wire\Model\EmailTemplateLanguageUpsertSharedBlocks::class => false,
            \MessageBird\Wire\Model\EmailTemplateLanguageSaved::class => false,
            \MessageBird\Wire\Model\EmailTemplateLanguageSavedSharedBlocks::class => false,
            \MessageBird\Wire\Model\EmailTemplateLanguageUpdate::class => false,
            \MessageBird\Wire\Model\EmailTemplateRollback::class => false,
            \MessageBird\Wire\Model\EmailTemplateSubmit::class => false,
            \MessageBird\Wire\Model\EmailTemplateSubmitProblem::class => false,
            \MessageBird\Wire\Model\EmailTemplateSubmitResult::class => false,
            \MessageBird\Wire\Model\EmailTemplateSubmitResultVersion::class => false,
            \MessageBird\Wire\Model\MailboxOwner::class => false,
            \MessageBird\Wire\Model\Mailbox::class => false,
            \MessageBird\Wire\Model\MailboxList::class => false,
            \MessageBird\Wire\Model\MailboxCreate::class => false,
            \MessageBird\Wire\Model\MailboxUpdate::class => false,
            \MessageBird\Wire\Model\MailboxStatsSummary::class => false,
            \MessageBird\Wire\Model\MailboxStatsSummaryDelivery::class => false,
            \MessageBird\Wire\Model\MailboxStatsSummaryEngagement::class => false,
            \MessageBird\Wire\Model\MailboxStatsSummaryLatency::class => false,
            \MessageBird\Wire\Model\MailboxStatsPoint::class => false,
            \MessageBird\Wire\Model\MailboxStatsPointDelivery::class => false,
            \MessageBird\Wire\Model\MailboxStatsPointEngagement::class => false,
            \MessageBird\Wire\Model\MailboxStatsPointLatency::class => false,
            \MessageBird\Wire\Model\MailboxStatsResponse::class => false,
            \MessageBird\Wire\Model\ReceiveRule::class => false,
            \MessageBird\Wire\Model\ReceiveRuleList::class => false,
            \MessageBird\Wire\Model\ReceiveRuleCreate::class => false,
            \MessageBird\Wire\Model\EmailThreadParticipantName::class => false,
            \MessageBird\Wire\Model\EmailThreadHighlights::class => false,
            \MessageBird\Wire\Model\EmailThread::class => false,
            \MessageBird\Wire\Model\EmailThreadList::class => false,
            \MessageBird\Wire\Model\EmailThreadLabelsUpdate::class => false,
            \MessageBird\Wire\Model\EmailThreadUpdateRequest::class => false,
            \MessageBird\Wire\Model\EmailThreadMessageRecipient::class => false,
            \MessageBird\Wire\Model\EmailThreadMessageAttachment::class => false,
            \MessageBird\Wire\Model\EmailThreadMessageSource::class => false,
            \MessageBird\Wire\Model\EmailThreadMessage::class => false,
            \MessageBird\Wire\Model\EmailThreadMessageList::class => false,
            \MessageBird\Wire\Model\EmailLabelsUpdate::class => false,
            \MessageBird\Wire\Model\EmailThreadMessageUpdateRequest::class => false,
            \MessageBird\Wire\Model\EmailThreadMessageBody::class => false,
            \MessageBird\Wire\Model\EmailThreadMessageAttachmentList::class => false,
            \MessageBird\Wire\Model\EmailThreadMessageReplyRequest::class => false,
            \MessageBird\Wire\Model\EmailMailboxScheduledMessage::class => false,
            \MessageBird\Wire\Model\EmailMailboxScheduledMessageList::class => false,
            \MessageBird\Wire\Model\EmailMailboxComposeRequest::class => false,
            \MessageBird\Wire\Model\WebhookFilter::class => false,
            \MessageBird\Wire\Model\WebhookEndpoint::class => false,
            \MessageBird\Wire\Model\WebhookEndpointFilter::class => false,
            \MessageBird\Wire\Model\WebhookEndpointList::class => false,
            \MessageBird\Wire\Model\WebhookEndpointCreate::class => false,
            \MessageBird\Wire\Model\WebhookEndpointCreated::class => false,
            \MessageBird\Wire\Model\WebhookConnectorSetupUpdate::class => false,
            \MessageBird\Wire\Model\WebhookConnectorSetupUpdateCredentials::class => false,
            \MessageBird\Wire\Model\WebhookDestinationUpdate::class => false,
            \MessageBird\Wire\Model\WebhookDestinationUpdateConnector::class => false,
            \MessageBird\Wire\Model\WebhookEndpointUpdate::class => false,
            \MessageBird\Wire\Model\WebhookEndpointUpdateFilter::class => false,
            \MessageBird\Wire\Model\WebhookRotateSecretResponse::class => false,
            \MessageBird\Wire\Model\WebhookTestRequest::class => false,
            \MessageBird\Wire\Model\WebhookTestResponse::class => false,
            \MessageBird\Wire\Model\WebhookReplayRequest::class => false,
            \MessageBird\Wire\Model\WebhookAttempt::class => false,
            \MessageBird\Wire\Model\WebhookAttemptList::class => false,
            \MessageBird\Wire\Model\WebhookClientCertificateSigningRequest::class => false,
            \MessageBird\Wire\Model\WebhookClientCertificate::class => false,
            \MessageBird\Wire\Model\WebhookClientCertificateCertificate::class => false,
            \MessageBird\Wire\Model\WebhookClientCertificateUpdate::class => false,
            \MessageBird\Wire\Model\WebhookClientCertificateUpload::class => false,
            \MessageBird\Wire\Model\WebhookCallbackOAuthHost::class => false,
            \MessageBird\Wire\Model\WebhookCallbackOAuthHostList::class => false,
            \MessageBird\Wire\Model\WebhookCallbackOAuthHostUpsert::class => false,
            \MessageBird\Wire\Model\WebhookOAuthProfile::class => false,
            \MessageBird\Wire\Model\WebhookOAuthProfileList::class => false,
            \MessageBird\Wire\Model\WebhookOAuthProfileCreate::class => false,
            \MessageBird\Wire\Model\WebhookOAuthProfileUpdate::class => false,
            \MessageBird\Wire\Model\WebhookOAuthProfileTestResponse::class => false,
            \MessageBird\Wire\Model\WorkspaceMTLSSettings::class => false,
            \MessageBird\Wire\Model\WorkspaceMTLSSettingsUpdate::class => false,
            \MessageBird\Wire\Model\MTLSCertificateAuthority::class => false,
            \MessageBird\Wire\Model\MTLSCertificateAuthorityList::class => false,
            \MessageBird\Wire\Model\MTLSCertificateAuthorityCreate::class => false,
            \MessageBird\Wire\Model\VoicePartySIPEndpoint::class => false,
            \MessageBird\Wire\Model\VoicePartyBridgePSTNEndpoint::class => false,
            \MessageBird\Wire\Model\VoicePartyBridgeSIPEndpoint::class => false,
            \MessageBird\Wire\Model\VoicePartyEndpoint::class => false,
            \MessageBird\Wire\Model\VoiceParty::class => false,
            \MessageBird\Wire\Model\VoiceLegTranscriptCue::class => false,
            \MessageBird\Wire\Model\VoiceSessionCredential::class => false,
            \MessageBird\Wire\Model\VoiceActor::class => false,
            \MessageBird\Wire\Model\VoiceMediaQuality::class => false,
            \MessageBird\Wire\Model\VoiceLegMediaPath::class => false,
            \MessageBird\Wire\Model\VoiceLegCost::class => false,
            \MessageBird\Wire\Model\VoiceLeg::class => false,
            \MessageBird\Wire\Model\VoiceLegActor::class => false,
            \MessageBird\Wire\Model\VoiceLegMedia::class => false,
            \MessageBird\Wire\Model\BillingPricingInterval::class => false,
            \MessageBird\Wire\Model\BillingOperatorNetwork::class => false,
            \MessageBird\Wire\Model\BillingOperatorNetworkList::class => false,
            \MessageBird\Wire\Model\NumberOwnership::class => false,
            \MessageBird\Wire\Model\NumberPricing::class => false,
            \MessageBird\Wire\Model\NumberPricingRecurringPrice::class => false,
            \MessageBird\Wire\Model\NumberPricingRecurringPeriod::class => false,
            \MessageBird\Wire\Model\NumberPricingError::class => false,
            \MessageBird\Wire\Model\Number::class => false,
            \MessageBird\Wire\Model\NumberList::class => false,
            \MessageBird\Wire\Model\AvailableNumberPricing::class => false,
            \MessageBird\Wire\Model\AvailableNumberPricingSetupPrice::class => false,
            \MessageBird\Wire\Model\AvailableNumberPricingRecurringPrice::class => false,
            \MessageBird\Wire\Model\AvailableNumberPricingRecurringPeriod::class => false,
            \MessageBird\Wire\Model\AvailableNumber::class => false,
            \MessageBird\Wire\Model\AvailableNumberOwnershipRequirements::class => false,
            \MessageBird\Wire\Model\AvailableNumberList::class => false,
            \MessageBird\Wire\Model\NumbersOrder::class => false,
            \MessageBird\Wire\Model\NumbersOrderOwnership::class => false,
            \MessageBird\Wire\Model\NumbersOrderList::class => false,
            \MessageBird\Wire\Model\NumbersOrderCompliance::class => false,
            \MessageBird\Wire\Model\NumbersOrderCreate::class => false,
            \MessageBird\Wire\Model\NumberBulkCancel::class => false,
            \MessageBird\Wire\Model\NumberBulkCancelResultItem::class => false,
            \MessageBird\Wire\Model\NumberBulkCancelResult::class => false,
            \MessageBird\Wire\Model\NumberUpdate::class => false,
            \MessageBird\Wire\Model\BillingRate::class => false,
            \MessageBird\Wire\Model\BillingAMBRate::class => false,
            \MessageBird\Wire\Model\BillingAMBRateList::class => false,
            \MessageBird\Wire\Model\BillingEmailRate::class => false,
            \MessageBird\Wire\Model\BillingEmailRateRecurringPeriod::class => false,
            \MessageBird\Wire\Model\BillingEmailRateList::class => false,
            \MessageBird\Wire\Model\BillingLookupEmailRate::class => false,
            \MessageBird\Wire\Model\BillingLookupEmailRateList::class => false,
            \MessageBird\Wire\Model\BillingLookupPhoneNumberRate::class => false,
            \MessageBird\Wire\Model\BillingLookupPhoneNumberRateList::class => false,
            \MessageBird\Wire\Model\BillingMMSInboundRate::class => false,
            \MessageBird\Wire\Model\BillingMMSInboundRateList::class => false,
            \MessageBird\Wire\Model\BillingMMSOutboundRate::class => false,
            \MessageBird\Wire\Model\BillingMMSOutboundRateList::class => false,
            \MessageBird\Wire\Model\BillingNumberRatePricing::class => false,
            \MessageBird\Wire\Model\BillingNumberRatePricingSetupPrice::class => false,
            \MessageBird\Wire\Model\BillingNumberRate::class => false,
            \MessageBird\Wire\Model\BillingNumberRateList::class => false,
            \MessageBird\Wire\Model\BillingSMS10DLCRatePricing::class => false,
            \MessageBird\Wire\Model\BillingSMS10DLCRatePricingSetupPrice::class => false,
            \MessageBird\Wire\Model\BillingSMS10DLCRatePricingRecurringPrice::class => false,
            \MessageBird\Wire\Model\BillingSMS10DLCRatePricingRecurringPeriod::class => false,
            \MessageBird\Wire\Model\BillingSMS10DLCRate::class => false,
            \MessageBird\Wire\Model\BillingSMS10DLCRateList::class => false,
            \MessageBird\Wire\Model\BillingSMSInboundRate::class => false,
            \MessageBird\Wire\Model\BillingSMSInboundRateList::class => false,
            \MessageBird\Wire\Model\BillingSMSOutboundRate::class => false,
            \MessageBird\Wire\Model\BillingSMSOutboundRateList::class => false,
            \MessageBird\Wire\Model\BillingSMSSenderRatePricing::class => false,
            \MessageBird\Wire\Model\BillingSMSSenderRatePricingSetupPrice::class => false,
            \MessageBird\Wire\Model\BillingSMSSenderRatePricingRecurringPrice::class => false,
            \MessageBird\Wire\Model\BillingSMSSenderRatePricingRecurringPeriod::class => false,
            \MessageBird\Wire\Model\BillingSMSSenderRate::class => false,
            \MessageBird\Wire\Model\BillingSMSSenderRateList::class => false,
            \MessageBird\Wire\Model\BillingVoiceFeatureRate::class => false,
            \MessageBird\Wire\Model\BillingVoiceFeatureRateList::class => false,
            \MessageBird\Wire\Model\BillingVoiceInboundRate::class => false,
            \MessageBird\Wire\Model\BillingVoiceInboundRateList::class => false,
            \MessageBird\Wire\Model\BillingVoiceOutboundRate::class => false,
            \MessageBird\Wire\Model\BillingVoiceOutboundRateList::class => false,
            \MessageBird\Wire\Model\BillingWhatsAppOutboundRate::class => false,
            \MessageBird\Wire\Model\BillingWhatsAppOutboundRateList::class => false,
            \MessageBird\Wire\Model\BillingWhatsAppCallingOutboundRate::class => false,
            \MessageBird\Wire\Model\BillingWhatsAppCallingOutboundRateList::class => false,
            \MessageBird\Wire\Model\BillingWhatsAppCallingInboundRate::class => false,
            \MessageBird\Wire\Model\BillingWhatsAppCallingInboundRateList::class => false,
            \MessageBird\Wire\Model\BillingWalletPaymentUnderReview::class => false,
            \MessageBird\Wire\Model\BillingWallet::class => false,
            \MessageBird\Wire\Model\BillingWalletList::class => false,
            \MessageBird\Wire\Model\VoiceTrunkIPACL::class => false,
            \MessageBird\Wire\Model\VoiceTrunkMedia::class => false,
            \MessageBird\Wire\Model\VoiceTrunk::class => false,
            \MessageBird\Wire\Model\VoiceTrunkList::class => false,
            \MessageBird\Wire\Model\VoiceTrunkMediaCreate::class => false,
            \MessageBird\Wire\Model\VoiceTrunkCreate::class => false,
            \MessageBird\Wire\Model\VoiceTrunkMediaUpdate::class => false,
            \MessageBird\Wire\Model\VoiceTrunkIPACLCreate::class => false,
            \MessageBird\Wire\Model\VoiceTrunkUpdate::class => false,
            \MessageBird\Wire\Model\VoiceTrunkGateway::class => false,
            \MessageBird\Wire\Model\VoiceTrunkGatewayList::class => false,
            \MessageBird\Wire\Model\VoiceTrunkGatewayCreate::class => false,
            \MessageBird\Wire\Model\VoiceTrunkGatewayUpdate::class => false,
            \MessageBird\Wire\Model\VoiceNumberDirections::class => false,
            \MessageBird\Wire\Model\VoiceInboundConfiguration::class => false,
            \MessageBird\Wire\Model\VoiceNumber::class => false,
            \MessageBird\Wire\Model\VoiceNumberList::class => false,
            \MessageBird\Wire\Model\VoiceInboundConfigurationPut::class => false,
            \MessageBird\Wire\Model\VoiceNumberUpdate::class => false,
            \MessageBird\Wire\Model\VoiceSettingsInboundConfiguration::class => false,
            \MessageBird\Wire\Model\VoiceDailySpendLimitLimit::class => false,
            \MessageBird\Wire\Model\VoiceDailySpendLimitUsed::class => false,
            \MessageBird\Wire\Model\VoiceDailySpendLimitRemaining::class => false,
            \MessageBird\Wire\Model\VoiceDailySpendLimitDefaultLimit::class => false,
            \MessageBird\Wire\Model\VoiceDailySpendLimitMaxLimit::class => false,
            \MessageBird\Wire\Model\VoiceDailySpendLimitWorkspaceLimit::class => false,
            \MessageBird\Wire\Model\VoiceSettings::class => false,
            \MessageBird\Wire\Model\VoiceSettingsDailySpendLimit::class => false,
            \MessageBird\Wire\Model\VoiceSettingsInboundConfigurationPut::class => false,
            \MessageBird\Wire\Model\VoiceDailySpendLimitUpdate::class => false,
            \MessageBird\Wire\Model\VoiceDailySpendLimitUpdateWorkspaceLimit::class => false,
            \MessageBird\Wire\Model\VoiceSettingsUpdate::class => false,
            \MessageBird\Wire\Model\VoiceVerifiedNumber::class => false,
            \MessageBird\Wire\Model\VoiceVerifiedNumberList::class => false,
            \MessageBird\Wire\Model\VoiceVerifiedNumberCreate::class => false,
            \MessageBird\Wire\Model\VoiceVerifiedNumberUpdate::class => false,
            \MessageBird\Wire\Model\VoiceVerifiedNumberVerifyRequest::class => false,
            \MessageBird\Wire\Model\VoiceRingGroup::class => false,
            \MessageBird\Wire\Model\VoiceRingGroupList::class => false,
            \MessageBird\Wire\Model\VoiceRingGroupCreate::class => false,
            \MessageBird\Wire\Model\VoiceRingGroupUpdate::class => false,
            \MessageBird\Wire\Model\VoiceRingGroupMember::class => false,
            \MessageBird\Wire\Model\VoiceRingGroupMemberList::class => false,
            \MessageBird\Wire\Model\VoiceRingGroupMemberCreate::class => false,
            \MessageBird\Wire\Model\VoiceRingGroupSummary::class => false,
            \MessageBird\Wire\Model\VoiceRegistrationDevice::class => false,
            \MessageBird\Wire\Model\VoiceRegistration::class => false,
            \MessageBird\Wire\Model\VoiceRegistrationList::class => false,
            \MessageBird\Wire\Model\VoiceRegistrationUpdate::class => false,
            \MessageBird\Wire\Model\VoiceSIPUser::class => false,
            \MessageBird\Wire\Model\VoiceSIPUserList::class => false,
            \MessageBird\Wire\Model\VoiceSIPUserCreate::class => false,
            \MessageBird\Wire\Model\VoiceSIPUserUpdate::class => false,
            \MessageBird\Wire\Model\VoiceSIPUserUpdateRoutingData::class => false,
            \MessageBird\Wire\Model\VoiceSIPUserCredentialIssue::class => false,
            \MessageBird\Wire\Model\VoiceSIPUserCredential::class => false,
            \MessageBird\Wire\Model\VoiceDestinationDailySpendLimit::class => false,
            \MessageBird\Wire\Model\VoiceDestinationDailySpendLimitLimit::class => false,
            \MessageBird\Wire\Model\VoiceDestinationDailySpendLimitUsed::class => false,
            \MessageBird\Wire\Model\VoiceDestinationDailySpendLimitRemaining::class => false,
            \MessageBird\Wire\Model\VoiceDestination::class => false,
            \MessageBird\Wire\Model\VoiceDestinationList::class => false,
            \MessageBird\Wire\Model\VoiceDestinationDailySpendLimitUpdate::class => false,
            \MessageBird\Wire\Model\VoiceDestinationDailySpendLimitUpdateLimit::class => false,
            \MessageBird\Wire\Model\DestinationSetting::class => false,
            \MessageBird\Wire\Model\VoiceDestinationsUpdate::class => false,
            \MessageBird\Wire\Model\EsimZone::class => false,
            \MessageBird\Wire\Model\EsimServiceCapabilities::class => false,
            \MessageBird\Wire\Model\EsimInstallation::class => false,
            \MessageBird\Wire\Model\EsimPackageBalance::class => false,
            \MessageBird\Wire\Model\EsimPackage::class => false,
            \MessageBird\Wire\Model\EsimPackagePrice::class => false,
            \MessageBird\Wire\Model\EsimZoneBalance::class => false,
            \MessageBird\Wire\Model\EsimAvailableAction::class => false,
            \MessageBird\Wire\Model\Esim::class => false,
            \MessageBird\Wire\Model\EsimCapabilities::class => false,
            \MessageBird\Wire\Model\EsimLastAttachment::class => false,
            \MessageBird\Wire\Model\EsimDelivery::class => false,
            \MessageBird\Wire\Model\EsimOrderFunding::class => false,
            \MessageBird\Wire\Model\EsimOrderFundingRequiredAmount::class => false,
            \MessageBird\Wire\Model\EsimOrder::class => false,
            \MessageBird\Wire\Model\EsimOrderPrice::class => false,
            \MessageBird\Wire\Model\EsimOrderDelivery::class => false,
            \MessageBird\Wire\Model\VoiceLegList::class => false,
            \MessageBird\Wire\Model\VoiceLegRecordingMedia::class => false,
            \MessageBird\Wire\Model\VoiceLegRecordingMediaSourceParty::class => false,
            \MessageBird\Wire\Model\VoiceLegRecording::class => false,
            \MessageBird\Wire\Model\VoiceLegTranscript::class => false,
            \MessageBird\Wire\Model\VoiceLegTranscriptSourceParty::class => false,
            \MessageBird\Wire\Model\VoiceLegRecordings::class => false,
            \MessageBird\Wire\Model\VoiceSequenceSavedExecutionEndpoint::class => false,
            \MessageBird\Wire\Model\VoiceSequenceSavedExecutionParty::class => false,
            \MessageBird\Wire\Model\VoiceSequenceSavedExecutionCallSample::class => false,
            \MessageBird\Wire\Model\VoiceSequenceSavedExecutionSample::class => false,
            \MessageBird\Wire\Model\VoiceSequenceSavedPreview::class => false,
            \MessageBird\Wire\Model\VoiceSequencePresentation::class => false,
            \MessageBird\Wire\Model\VoiceSequenceDefinition::class => false,
            \MessageBird\Wire\Model\VoiceCallSequence::class => false,
            \MessageBird\Wire\Model\VoiceCall::class => false,
            \MessageBird\Wire\Model\CreateVoiceCallSequenceRequest::class => false,
            \MessageBird\Wire\Model\CreateVoiceCallSequenceRequestDefinition::class => false,
            \MessageBird\Wire\Model\CreateVoiceCallRequest::class => false,
            \MessageBird\Wire\Model\VoiceCallTranscriptCue::class => false,
            \MessageBird\Wire\Model\VoiceCallTranscript::class => false,
            \MessageBird\Wire\Model\EsimZoneList::class => false,
            \MessageBird\Wire\Model\EsimOfferPhone::class => false,
            \MessageBird\Wire\Model\EsimOfferSummary::class => false,
            \MessageBird\Wire\Model\EsimOfferSummaryPhone::class => false,
            \MessageBird\Wire\Model\EsimOfferList::class => false,
            \MessageBird\Wire\Model\EsimOffer::class => false,
            \MessageBird\Wire\Model\EsimOfferZone::class => false,
            \MessageBird\Wire\Model\EsimCountryRequirements::class => false,
            \MessageBird\Wire\Model\EsimOfferRequirements::class => false,
            \MessageBird\Wire\Model\EsimOrderBatchItem::class => false,
            \MessageBird\Wire\Model\EsimOrderBatchCreate::class => false,
            \MessageBird\Wire\Model\EsimOrderBatch::class => false,
            \MessageBird\Wire\Model\EsimOrderList::class => false,
            \MessageBird\Wire\Model\EsimOrderRecurrence::class => false,
            \MessageBird\Wire\Model\EsimOrderCreate::class => false,
            \MessageBird\Wire\Model\EsimOrderCreateExpectedPrice::class => false,
            \MessageBird\Wire\Model\EsimCheckoutFunding::class => false,
            \MessageBird\Wire\Model\EsimCheckoutFundingShortfall::class => false,
            \MessageBird\Wire\Model\EsimCheckoutOneTime::class => false,
            \MessageBird\Wire\Model\EsimCheckoutRecurrence::class => false,
            \MessageBird\Wire\Model\EsimCheckoutRecurrenceQuote::class => false,
            \MessageBird\Wire\Model\EsimCheckoutOptions::class => false,
            \MessageBird\Wire\Model\EsimRecurringOffer::class => false,
            \MessageBird\Wire\Model\EsimRecurringSubscription::class => false,
            \MessageBird\Wire\Model\EsimRecurringSubscriptionPrice::class => false,
            \MessageBird\Wire\Model\EsimRecurringSubscriptionList::class => false,
            \MessageBird\Wire\Model\EsimRecurringSubscriptionCreate::class => false,
            \MessageBird\Wire\Model\EsimRecurringPeriod::class => false,
            \MessageBird\Wire\Model\EsimRecurringPeriodList::class => false,
            \MessageBird\Wire\Model\EsimSubscriber::class => false,
            \MessageBird\Wire\Model\EsimSubscriberList::class => false,
            \MessageBird\Wire\Model\EsimSubscriberCreate::class => false,
            \MessageBird\Wire\Model\EsimAssignment::class => false,
            \MessageBird\Wire\Model\EsimAssignmentCreate::class => false,
            \MessageBird\Wire\Model\EsimSummary::class => false,
            \MessageBird\Wire\Model\EsimSummaryRenewal::class => false,
            \MessageBird\Wire\Model\EsimList::class => false,
            \MessageBird\Wire\Model\EsimUpdate::class => false,
            \MessageBird\Wire\Model\EsimInstallationInstructions::class => false,
            \MessageBird\Wire\Model\EsimCredentials::class => false,
            \MessageBird\Wire\Model\EsimCredentialsInstructions::class => false,
            \MessageBird\Wire\Model\EsimCredentialsDelivery::class => false,
            \MessageBird\Wire\Model\EsimCredentialsDeliveryInstallLink::class => false,
            \MessageBird\Wire\Model\EsimDeliveryList::class => false,
            \MessageBird\Wire\Model\EsimInstallLink::class => false,
            \MessageBird\Wire\Model\EsimPackageList::class => false,
            \MessageBird\Wire\Model\EsimCompatibleOfferList::class => false,
            \MessageBird\Wire\Model\EsimSettings::class => false,
            \MessageBird\Wire\Model\EsimSettingsUpdate::class => false,
            \MessageBird\Wire\Model\EmailStatsComparisonDeltaWrapper::class => false,
            \MessageBird\Wire\Model\SMSStatsComparisonDeltaWrapper::class => false,
            \MessageBird\Wire\Model\SMSInboundStatsComparisonDeltaWrapper::class => false,
            \MessageBird\Wire\Model\WhatsAppStatsComparisonDeltaWrapper::class => false,
            \MessageBird\Wire\Model\WhatsAppInboundStatsComparisonDeltaWrapper::class => false,
            \MessageBird\Wire\Model\WhatsAppNumberErrorWrapper::class => false,
            \MessageBird\Wire\Model\SMSSenderDestinationsWrapper::class => false,
            \MessageBird\Wire\Model\VerificationFlashCallWrapper::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveHeaderWrapper::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveListWrapper::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveCtaUrlWrapper::class => false,
            \MessageBird\Wire\Model\WhatsAppInteractiveVoiceCallWrapper::class => false,
            \MessageBird\Wire\Model\WhatsAppMessageTemplateWrapper::class => false,
            \MessageBird\Wire\Model\WhatsAppConversationRecipientWrapper::class => false,
            \MessageBird\Wire\Model\WhatsAppAgentNotificationErrorWrapper::class => false,
            \MessageBird\Wire\Model\AMBConversationAuthenticationWrapper::class => false,
            \MessageBird\Wire\Model\WhatsAppBusinessAccountBanWrapper::class => false,
            \MessageBird\Wire\Model\EmailHealthSignalThresholdsWrapper::class => false,
            \MessageBird\Wire\Model\AvailableNumberPricingWrapper::class => false,
            \MessageBird\Wire\Model\EsimPackageBalanceWrapper::class => false,
            \MessageBird\Wire\Model\EsimInstallationWrapper::class => false,
            \Jane\Component\JsonSchemaRuntime\Reference::class => false,
        ];
    }
}
