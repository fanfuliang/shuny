<?php

namespace GRIM_SG\Vendor;

use GRIM_SG\GoogleNews;

class SitemapGenerator {
	public $sitemapFileName = 'sitemap.xml';

	public $sitemapIndexFileName = 'sitemap-index.xml';

	public $robotsFileName = 'robots.txt';

	public $maxURLsPerSitemap = 50000;

	public $createGZipFile = false;

	private $baseURL;

	private $basePath;

	private $searchEngines = array(
		array(
			'http://search.yahooapis.com/SiteExplorerService/V1/updateNotification?appid=USERID&url=',
			'http://search.yahooapis.com/SiteExplorerService/V1/ping?sitemap=',
		),
		'http://www.google.com/webmasters/tools/ping?sitemap=',
		'http://submissions.ask.com/ping?sitemap=',
		'http://www.bing.com/webmaster/ping.aspx?siteMap=',
	);

	private $urls = array();

	private $sitemaps;

	private $sitemapIndex;

	private $sitemapFullURL;

	/**
	 * Constructor.
	 *
	 * @param string $baseURL You site URL, with / at the end.
	 * @param string|null $basePath Relative path where sitemap and robots should be stored.
	 */
	public function __construct( $baseURL, $basePath = "" ) {
		$this->baseURL  = $baseURL;
		$this->basePath = $basePath;
	}

	public function addUrls( $urls_array, $callback = 'addUrl' ) {
		if ( ! is_array( $urls_array ) ) {
			throw new \InvalidArgumentException( 'Array as argument should be given.' );
		}

		foreach ( $urls_array as $url ) {
			$this->{$callback}( $url );
		}
	}

	/**
	 * Use this to add single URL to Google News Sitemap.
	 */
	public function addNewsUrl( $item ) {
		$url = $item[0] ?? null;

		$this->validateUrl( $url );

		$tmp                     = array();
		$tmp['loc']              = $url;
		$tmp['publication_name'] = $item[1] ?? null;
		$tmp['language']         = $item[2] ?? null;
		$tmp['title']            = $item[3] ?? null;

		if ( isset( $item[4] ) ) {
			$tmp['lastmod'] = $item[4];
		}

		if ( sgg_pro_enabled() ) {
			$tmp['keywords']      = implode( ', ', apply_filters( 'sgg_news_keywords', array(), $item[5] ?? null ) );
			$tmp['stock_tickers'] = implode( ', ', apply_filters( 'sgg_news_stock_tickers', array(), $item[5] ?? null ) );
		}

		$this->urls[] = $tmp;
	}

	/**
	 * Use this to add single URL to Sitemap.
	 */
	public function addMediaUrl( $item ) {
		$url = $item[0] ?? null;

		$this->validateUrl( $url );

		$tmp        = array();
		$tmp['loc'] = $url;

		if ( isset( $item[1] ) ) {
			$tmp['media'] = $item[1];
		}

		$this->urls[] = $tmp;
	}

	/**
	 * Use this to add single URL to Sitemap.
	 */
	public function addUrl( $item ) {
		$url = $item[0] ?? null;

		$this->validateUrl( $url );

		$tmp        = array();
		$tmp['loc'] = $url;

		if ( isset( $item[1] ) ) {
			$tmp['lastmod'] = $item[1];
		}
		if ( isset( $item[2] ) ) {
			$tmp['changefreq'] = $item[2];
		}
		if ( isset( $item[3] ) ) {
			$tmp['priority'] = $item[3];
		}

		$this->urls[] = $tmp;
	}

	/**
	 * Validate Sitemap Item URL
	 */
	public function validateUrl( $url ) {
		if ( null === $url ) {
			throw new \InvalidArgumentException( 'URL is mandatory. At least one argument should be given.' );
		}

		$urlLenght = extension_loaded( 'mbstring' ) ? mb_strlen( $url ) : strlen( $url );
		if ( $urlLenght > 2048 ) {
			throw new \InvalidArgumentException(
				"URL lenght can't be bigger than 2048 characters.
                        Note, that precise url length check is guaranteed only using mb_string extension.
                        Make sure Your server allow to use mbstring extension."
			);
		}
	}

	/**
	 * Create sitemap in memory.
	 */
	public function createSitemap( $template = 'sitemap', $headers = '' ) {
		if ( ! isset( $this->urls ) ) {
			throw new \BadMethodCallException( 'To create sitemap, call addUrl or addUrls function first.' );
		}

		if ( $this->maxURLsPerSitemap > 50000 ) {
			throw new \InvalidArgumentException( 'More than 50,000 URLs per single sitemap is not allowed.' );
		}

		$settings      = ( new Controller() )->get_settings();
		$generatorInfo = '<!-- generator="GoogleXmlSitemapGenerator" -->
								<!-- sitemap-generator-url="https://wpgrim.net" sitemap-generator-version="1.0" -->';

		$sitemapHeader      = '<?xml version="1.0" encoding="UTF-8" ?>
								<?xml-stylesheet type="text/xsl" href="' . sgg_xsl_template_url( $template ) . '"?>' . $generatorInfo . '
								<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . $headers . '></urlset>';
		$sitemapIndexHeader = '<?xml version="1.0" encoding="UTF-8"?>' . $generatorInfo . '
								<sitemapindex
								xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
								xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/siteindex.xsd"
								xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
								</sitemapindex>';

		$xml = new \SimpleXMLElement( $sitemapHeader );

		foreach ( array_chunk( $this->urls, $this->maxURLsPerSitemap ) as $sitemap ) {
			foreach ( $sitemap as $url ) {
				$row = $xml->addChild( 'url' );
				$row->addChild( 'loc', htmlspecialchars( $url['loc'], ENT_QUOTES, 'UTF-8' ) );

				if ( 'google-news' === $template ) {
					if ( GoogleNews::is_older_than_48h( $url['lastmod'] ) ) {
						$row->addChild( 'lastmod', $url['lastmod'] );
					} else {
						$news = $row->addChild( 'xmlns:news:news' );

						if ( isset( $url['publication_name'] ) ) {
							$publication = $news->addChild( 'xmlns:news:publication' );

							$publication->addChild( 'xmlns:news:name', esc_html( $url['publication_name'] ) );
							$publication->addChild( 'xmlns:news:language', $url['language'] );
						}
						if ( isset( $url['lastmod'] ) ) {
							$news->addChild( 'xmlns:news:publication_date', $url['lastmod'] );
						}
						if ( isset( $url['title'] ) ) {
							$news->addChild( 'xmlns:news:title', esc_html( $url['title'] ) );
						}

						if ( sgg_pro_enabled() ) {
							$news->addChild( 'xmlns:news:keywords', $url['keywords'] );
							$news->addChild( 'xmlns:news:stock_tickers', $url['stock_tickers'] );
						}
					}
				} elseif ( 'image-sitemap' === $template ) {
					if ( ! empty( $url['media'] ) ) {
						foreach ( $url['media'] as $image ) {
							$image_row = $row->addChild( 'xmlns:image:image' );
							$image_row->addChild( 'xmlns:image:loc', $image );
						}
					}
				} elseif ( 'video-sitemap' === $template ) {
					if ( ! empty( $url['media'] ) ) {
						foreach ( $url['media'] as $video ) {
							$video_row = $row->addChild( 'xmlns:video:video' );
							$video_row->addChild( 'xmlns:video:thumbnail_loc', esc_url( $video['thumbnail'] ?? '' ) );
							$video_row->addChild( 'xmlns:video:title', esc_html( $video['title'] ?? '' ) );
							$video_row->addChild( 'xmlns:video:description', esc_html( $video['description'] ?? '' ) );
							$video_row->addChild( 'xmlns:video:player_loc', esc_url( $video['player_loc'] ?? '' ) );
							$video_row->addChild( 'xmlns:video:duration', esc_html( $video['duration'] ?? '' ) );
						}
					}
				} else {
					if ( isset( $url['lastmod'] ) ) {
						$row->addChild( 'lastmod', $url['lastmod'] );
					}
					if ( isset( $url['changefreq'] ) ) {
						$row->addChild( 'changefreq', $url['changefreq'] );
					}
					if ( isset( $url['priority'] ) ) {
						$row->addChild( 'priority', $url['priority'] );
					}
				}
			}
		}

		if ( sgg_pro_enabled() && $settings->minimize_sitemap ) {
			$this->sitemaps[] = $xml->asXML();
		} else {
			$dom               = dom_import_simplexml($xml)->ownerDocument;
			$dom->formatOutput = true;
			$this->sitemaps[]  = $dom->saveXML();
		}

		if ( sizeof( $this->sitemaps ) > 1000 ) {
			throw new \LengthException( 'Sitemap index can contains 1000 single sitemaps. Perhaps You trying to submit too many URLs.' );
		}

		if ( sizeof( $this->sitemaps ) > 1 ) {
			for ( $i = 0; $i < sizeof( $this->sitemaps ); $i ++ ) {
				$this->sitemaps[ $i ] = array(
					str_replace( '.xml', ( $i + 1 ) . '.xml.gz', $this->sitemapFileName ),
					$this->sitemaps[ $i ]
				);
			}

			$xml = new \SimpleXMLElement( $sitemapIndexHeader );

			foreach ( $this->sitemaps as $sitemap ) {
				$row = $xml->addChild( 'sitemap' );
				$row->addChild( 'loc', $this->baseURL . htmlentities( $sitemap[0] ) );
				$row->addChild( 'lastmod', date( 'c' ) );
			}

			$this->sitemapFullURL = $this->baseURL . $this->sitemapIndexFileName;
			$this->sitemapIndex   = array(
				$this->sitemapIndexFileName,
				$xml->asXML()
			);
		} else {
			if ( $this->createGZipFile ) {
				$this->sitemapFullURL = $this->baseURL . $this->sitemapFileName . '.gz';
			} else {
				$this->sitemapFullURL = $this->baseURL . $this->sitemapFileName;
			}
			$this->sitemaps[0] = array(
				$this->sitemapFileName,
				$this->sitemaps[0]
			);
		}
	}

	/**
	 * Returns created sitemaps as array of strings.
	 * Use it You want to work with sitemap without saving it as files.
	 * @return array of strings
	 * @access public
	 */
	public function toArray() {
		if ( isset( $this->sitemapIndex ) ) {
			return array_merge( array( $this->sitemapIndex ), $this->sitemaps );
		} else {
			return $this->sitemaps;
		}
	}

	/**
	 * Will print sitemaps.
	 * @access public
	 */
	public function outputSitemap( $template, $is_xml ) {
		ob_get_clean();

		if ( $is_xml ) {
			header( 'Content-Type: text/xml; charset=utf-8' );
		} else {
			ob_start();
		}

		echo $this->sitemaps[0][1] ?? '';

		if ( ! $is_xml ) {
			$xml_source = ob_get_clean();

			$xml = new \DOMDocument();
			$xml->loadXML( $xml_source );

			$xsl = new \DOMDocument();
			$xsl->load( sgg_xsl_template_path( $template ) );

			$proc = new \XSLTProcessor();
			$proc->importStyleSheet( $xsl );

			$dom_tran_obj = $proc->transformToDoc( $xml );

			foreach ( $dom_tran_obj->childNodes as $node ) {
				echo $dom_tran_obj->saveXML( $node ) . "\n";
			}
		}

		if ( ob_get_contents() ) {
			ob_end_flush();
		}
	}

	/**
	 * Will write sitemaps as files.
	 * @access public
	 */
	public function writeSitemap() {
		if ( ! isset( $this->sitemaps ) ) {
			throw new \BadMethodCallException( 'To write sitemap, call createSitemap function first.' );
		}
		if ( isset( $this->sitemapIndex ) ) {
			$this->_writeFile( $this->sitemapIndex[1], $this->basePath, $this->sitemapIndex[0] );
			foreach ( $this->sitemaps as $sitemap ) {
				$this->_writeGZipFile( $sitemap[1], $this->basePath, $sitemap[0] );
			}
		} else {
			$this->_writeFile( $this->sitemaps[0][1], $this->basePath, $this->sitemaps[0][0] );
			if ( $this->createGZipFile ) {
				$this->_writeGZipFile( $this->sitemaps[0][1], $this->basePath, $this->sitemaps[0][0] . ".gz" );
			}
		}
	}

	/**
	 * If robots.txt file exist, will update information about newly created sitemaps.
	 * If there is no robots.txt will, create one and put into it information about sitemaps.
	 * @access public
	 */
	public function updateRobots() {
		if ( ! isset( $this->sitemaps ) ) {
			throw new \BadMethodCallException( 'To update robots.txt, call createSitemap function first.' );
		}
		$sampleRobotsFile = "User-agent: *\nAllow: /";
		if ( file_exists( $this->basePath . $this->robotsFileName ) ) {
			$robotsFile        = explode( "\n", file_get_contents( $this->basePath . $this->robotsFileName ) );
			$robotsFileContent = "";
			foreach ( $robotsFile as $key => $value ) {
				if ( substr( $value, 0, 8 ) == 'Sitemap:' ) {
					unset( $robotsFile[ $key ] );
				} else {
					$robotsFileContent .= $value . "\n";
				}
			}
			$robotsFileContent .= "Sitemap: $this->sitemapFullURL";
			if ( $this->createGZipFile && ! isset( $this->sitemapIndex ) ) {
				$robotsFileContent .= "\nSitemap: " . $this->sitemapFullURL . ".gz";
			}
			file_put_contents( $this->basePath . $this->robotsFileName, $robotsFileContent );
		} else {
			$sampleRobotsFile = $sampleRobotsFile . "\n\nSitemap: " . $this->sitemapFullURL;
			if ( $this->createGZipFile && ! isset( $this->sitemapIndex ) ) {
				$sampleRobotsFile .= "\nSitemap: " . $this->sitemapFullURL . ".gz";
			}
			file_put_contents( $this->basePath . $this->robotsFileName, $sampleRobotsFile );
		}
	}

	/**
	 * Will inform search engines about newly created sitemaps.
	 * Google, Ask, Bing and Yahoo will be noticed.
	 * If You don't pass yahooAppId, Yahoo still will be informed,
	 * but this method can be used once per day. If You will do this often,
	 * message that limit was exceeded  will be returned from Yahoo.
	 *
	 * @param string $yahooAppId Your site Yahoo appid.
	 *
	 * @return array of messages and http codes from each search engine
	 * @access public
	 */
	public function submitSitemap( $yahooAppId = null ) {
		if ( ! isset( $this->sitemaps ) ) {
			throw new \BadMethodCallException( 'To submit sitemap, call createSitemap function first.' );
		}

		if ( ! extension_loaded( 'curl' ) ) {
			throw new \BadMethodCallException( 'cURL library is needed to do submission.' );
		}

		$searchEngines    = $this->searchEngines;
		$searchEngines[0] = isset( $yahooAppId ) ? str_replace( 'USERID', $yahooAppId, $searchEngines[0][0] ) : $searchEngines[0][1];
		$result           = array();

		for ( $i = 0; $i < sizeof( $searchEngines ); $i ++ ) {
			$submitSite = curl_init( $searchEngines[ $i ] . htmlspecialchars( $this->sitemapFullURL, ENT_QUOTES, 'UTF-8' ) );
			curl_setopt( $submitSite, CURLOPT_RETURNTRANSFER, true );
			$responseContent = curl_exec( $submitSite );
			$response        = curl_getinfo( $submitSite );
			$submitSiteShort = array_reverse( explode( '.', parse_url( $searchEngines[ $i ], PHP_URL_HOST ) ) );
			$result[]        = array(
				'site'      => $submitSiteShort[1] . '.' . $submitSiteShort[0],
				'fullsite'  => $searchEngines[ $i ] . htmlspecialchars( $this->sitemapFullURL, ENT_QUOTES, 'UTF-8' ),
				'http_code' => $response['http_code'],
				'message'   => str_replace( "\n", ' ', strip_tags( $responseContent ) )
			);
		}

		return $result;
	}

	/**
	 * Save file.
	 *
	 * @param string $content
	 * @param string $filePath
	 * @param string $fileName
	 *
	 * @return bool
	 * @access private
	 */
	private function _writeFile( $content, $filePath, $fileName ) {
		$file = fopen( $filePath . $fileName, 'w' );
		fwrite( $file, $content );

		return fclose( $file );
	}

	/**
	 * Save GZipped file.
	 *
	 * @param string $content
	 * @param string $filePath
	 * @param string $fileName
	 *
	 * @return bool
	 * @access private
	 */
	private function _writeGZipFile( $content, $filePath, $fileName ) {
		$file = gzopen( $filePath . $fileName, 'w' );
		gzwrite( $file, $content );

		return gzclose( $file );
	}
}
